from flask import Flask, Response
import cv2

app = Flask(__name__)

# Open two webcams
camera_slot1 = cv2.VideoCapture(0)  # Slot 1
camera_slot2 = cv2.VideoCapture(1)  # Slot 2

def gen_frames(camera):
    while True:
        success, frame = camera.read()
        if not success:
            break
        else:
            ret, buffer = cv2.imencode('.jpg', frame)
            frame = buffer.tobytes()
            yield (b'--frame\r\n'
                   b'Content-Type: image/jpeg\r\n\r\n' + frame + b'\r\n')

# Route for slot 1 camera
@app.route('/video/slot1')
def video_slot1():
    return Response(gen_frames(camera_slot1), mimetype='multipart/x-mixed-replace; boundary=frame')

# Route for slot 2 camera
@app.route('/video/slot2')
def video_slot2():
    return Response(gen_frames(camera_slot2), mimetype='multipart/x-mixed-replace; boundary=frame')

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=8080)
