import cv2
import requests
import time
import threading
import os
import datetime

API_TOKEN = '64bf7a66b76c96ea21b90028a620b48984bb0b48'  # Plate Recognizer token

def capture_and_recognize(camera_index, slot_id, img_path, detected_plate_file):
    while True:
        print(f"[{datetime.datetime.now()}] [Slot {slot_id}] Opening camera {camera_index}...")
        cap = cv2.VideoCapture(camera_index)
        if not cap.isOpened():
            print(f"[Slot {slot_id}] Camera {camera_index} failed to open!")
            time.sleep(5)
            continue
        ret, frame = cap.read()
        if ret:
            cv2.imwrite(img_path, frame)
            print(f"[Slot {slot_id}] Image captured and saved to {img_path}")
            if os.path.exists(img_path):
                print(f"[Slot {slot_id}] File {img_path} exists. Size: {os.path.getsize(img_path)} bytes")
            else:
                print(f"[Slot {slot_id}] File {img_path} was not created!")
        else:
            print(f'[Slot {slot_id}] Camera capture failed (ret is False).')
            cap.release()
            time.sleep(5)
            continue
        cap.release()

        with open(img_path, 'rb') as img_file:
            response = requests.post(
                'https://api.platerecognizer.com/v1/plate-reader/',
                files={'upload': img_file},
                headers={'Authorization': f'Token {API_TOKEN}'}
            )
            result = response.json()
            print(f"[Slot {slot_id}] Recognition result: {result}")
            if result.get('results'):
                plate = result['results'][0]['plate']
                print(f'[Slot {slot_id}] Detected Plate: {plate}')
                with open(detected_plate_file, 'w') as f:
                    f.write(plate)
                try:
                    log_response = requests.post(
                        'http://localhost/SmartParkMini-City/php/log_plate_entry.php',
                        data={'plate_number': plate, 'slot': slot_id}
                    )
                    print(f'[Slot {slot_id}] Log Plate Entry Response: {log_response.text}')
                except Exception as e:
                    print(f'[Slot {slot_id}] Error logging plate entry: {e}')
            else:
                print(f'[Slot {slot_id}] No plate detected.')
                with open(detected_plate_file, 'w') as f:
                    f.write('')
                # Send blank plate to log_plate_entry.php to clear warnings and log blank entry
                try:
                    log_response = requests.post(
                        'http://localhost/SmartParkMini-City/php/log_plate_entry.php',
                        data={'plate_number': '', 'slot': slot_id}
                    )
                    print(f'\n[Slot {slot_id}] [NO PLATE DETECTED] log_plate_entry.php response:')
                    print(log_response.text)
                except Exception as e:
                    print(f'[Slot {slot_id}] Error logging plate entry (no plate): {e}')
        time.sleep(5)  # wait 5 seconds before next capture

if __name__ == "__main__":
    print("Starting automatic plate recognition for A1 (id=39) and A2 (id=2). Press Ctrl+C to stop.")
    # A1: camera 0, slot_id 39; A2: camera 1, slot_id 2
    t1 = threading.Thread(target=capture_and_recognize, args=(0, '39', 'plate_A1.jpg', 'detected_plate_A1.txt'))
    t2 = threading.Thread(target=capture_and_recognize, args=(1, '2', 'plate_A2.jpg', 'detected_plate_A2.txt'))
    t1.start()
    t2.start()
    try:
        while True:
            time.sleep(1)
    except KeyboardInterrupt:
        print("\nStopped automatic plate recognition for both slots.")
