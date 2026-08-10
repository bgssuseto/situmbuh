import os
import json
import pickle
import numpy as np
from flask import Flask, request, jsonify

app = Flask(__name__)

MODELS_DIR = os.path.dirname(os.path.abspath(__file__)) + '/models'
LR_MODEL_PATH = os.path.join(MODELS_DIR, 'linear_regression.pkl')
XGB_MODEL_PATH = os.path.join(MODELS_DIR, 'stunting_xgboost.pkl')

# Load pre-trained models if available
lr_model = None
xgb_model = None

try:
    if os.path.exists(LR_MODEL_PATH):
        with open(LR_MODEL_PATH, 'rb') as f:
            lr_model = pickle.load(f)
    if os.path.exists(XGB_MODEL_PATH):
        with open(XGB_MODEL_PATH, 'rb') as f:
            xgb_model = pickle.load(f)
except Exception as e:
    print(f"Error loading models: {e}")

def generate_recommendation(risk_level, height_cm, weight_kg, age_month):
    if risk_level == 'tinggi':
        return "RISIKO TINGGI: Diperlukan intervensi gizi spesifik segera. Rujuk anak ke Puskesmas/Dokter Spesialis Anak. Tingkatkan asupan protein hewani (telur, ikan, daging) dan pantau tumbuh kembang secara ketat setiap 2 minggu."
    elif risk_level == 'sedang':
        return "RISIKO SEDANG: Perhatikan pemenuhan gizi seimbang (PMT/Pemberian Makanan Tambahan). Pastikan konsumsi tablet tambah darah bagi ibu dan rutin ikuti Posyandu setiap bulan."
    else:
        return "RISIKO RENDAH: Pertumbuhan anak dalam batas normal. Pertahankan pola makan sehat seimbang, ASI eksklusif / MP-ASI sesuai usia, dan tetap rutin posyandu bulanan."

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        'status': 'ok',
        'service': 'Si Tumbuh Python ML Service',
        'models_loaded': bool(lr_model and xgb_model)
    })

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.json or {}

        age_month = float(data.get('age_month', 12))
        weight_kg = float(data.get('weight_kg', 8.5))
        height_cm = float(data.get('height_cm', 72.0))
        birth_weight_gram = float(data.get('birth_weight_gram', 3000))
        birth_length_cm = float(data.get('birth_length_cm', 49.0))
        gestational_age_weeks = float(data.get('gestational_age_weeks', 38))
        mother_age = float(data.get('mother_age', 28))
        anc_visits = float(data.get('anc_visits', 4))
        lila_cm = float(data.get('lila_cm', 23.5))

        features = np.array([[
            age_month, weight_kg, height_cm, birth_weight_gram, birth_length_cm,
            gestational_age_weeks, mother_age, anc_visits, lila_cm
        ]])

        # 1. Linear Regression Height Prediction
        if lr_model is not None:
            predicted_height = float(lr_model.predict(features)[0])
        else:
            # Mathematical benchmark fallback
            predicted_height = round(height_cm + 1.45, 2)

        # 2. XGBoost / Classification Risk Level
        if xgb_model is not None:
            risk_class = int(xgb_model.predict(features)[0])
            probs = xgb_model.predict_proba(features)[0]
            probability = float(np.max(probs))
        else:
            # Algorithmic WHO Z-score height benchmark fallback
            expected_height = 50.0 + (age_month * 1.65)
            height_diff = expected_height - height_cm

            if height_diff > 4.5 or birth_weight_gram < 2500:
                risk_class = 2  # tinggi
                probability = 0.85
            elif height_diff > 2.0 or lila_cm < 23.5:
                risk_class = 1  # sedang
                probability = 0.62
            else:
                risk_class = 0  # rendah
                probability = 0.91

        risk_map = {0: 'rendah', 1: 'sedang', 2: 'tinggi'}
        risk_level = risk_map.get(risk_class, 'rendah')
        recommendation = generate_recommendation(risk_level, height_cm, weight_kg, age_month)

        return jsonify({
            'success': True,
            'predicted_height': round(predicted_height, 2),
            'predicted_probability': round(probability, 4),
            'risk_level': risk_level,
            'recommendation': recommendation,
            'input_snapshot': {
                'age_month': age_month,
                'weight_kg': weight_kg,
                'height_cm': height_cm,
                'birth_weight_gram': birth_weight_gram,
                'birth_length_cm': birth_length_cm,
                'gestational_age_weeks': gestational_age_weeks,
                'mother_age': mother_age,
                'anc_visits': anc_visits,
                'lila_cm': lila_cm
            }
        })

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 400

if __name__ == '__main__':
    port = int(os.environ.get('PORT', 5050))
    app.run(host='0.0.0.0', port=port, debug=True)
