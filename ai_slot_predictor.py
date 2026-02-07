import pandas as pd
from prophet import Prophet
from flask import Flask, request, jsonify
import pickle
import os

app = Flask(__name__)

MODEL_PATH = 'slot_model.pkl'
DATA_PATH = 'reservations.csv'

# Train model if not exists
def train_model(slot_id):
    df = pd.read_csv(DATA_PATH)
    slot_data = df[df['slot_id'] == slot_id]
    slot_data['ds'] = pd.to_datetime(slot_data['reservation_date'] + ' ' + slot_data['start_time'])
    slot_data['y'] = (slot_data['status'] == 'available').astype(int)
    # Check if may sapat na data
    if slot_data[['ds', 'y']].dropna().shape[0] < 2:
        return None  # Kulang ang data
    model = Prophet()
    model.fit(slot_data[['ds', 'y']])
    with open(f'slot_{slot_id}_model.pkl', 'wb') as f:
        pickle.dump(model, f)
    return model

# Load or train model
def get_model(slot_id):
    model_file = f'slot_{slot_id}_model.pkl'
    if os.path.exists(model_file):
        with open(model_file, 'rb') as f:
            return pickle.load(f)
    else:
        return train_model(slot_id)

@app.route('/predict', methods=['GET'])
def predict():
    slot_id = int(request.args.get('slot_id', 1))
    hours = int(request.args.get('hours', 24))
    model = get_model(slot_id)
    if model is None:
        # Kulang ang data, default probability
        return jsonify({'slot_id': slot_id, 'probability': 50, 'note': 'Insufficient data, using default value.'})
    future = model.make_future_dataframe(periods=hours, freq='h')
    forecast = model.predict(future)
    # Return last prediction (next hour)
    yhat = float(forecast.iloc[-1]['yhat'])
    return jsonify({'slot_id': slot_id, 'probability': round(yhat * 100, 2)})

if __name__ == '__main__':
    app.run(port=5005)
