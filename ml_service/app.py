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
        'models_loaded': {
            'linear_regression': lr_model is not None,
            'xgboost': xgb_model is not None
        }
    })

@app.route('/predict', methods=['POST'])
def predict():
    # Backward compatibility for combined prediction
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

        if lr_model is not None:
            predicted_height = float(lr_model.predict(features)[0])
        else:
            predicted_height = round(height_cm + 1.45, 2)

        if xgb_model is not None:
            risk_class = int(xgb_model.predict(features)[0])
            probs = xgb_model.predict_proba(features)[0]
            probability = float(np.max(probs))
        else:
            expected_height = 50.0 + (age_month * 1.65)
            height_diff = expected_height - height_cm

            if height_diff > 4.5 or birth_weight_gram < 2500:
                risk_class = 2
                probability = 0.85
            elif height_diff > 2.0 or lila_cm < 23.5:
                risk_class = 1
                probability = 0.62
            else:
                risk_class = 0
                probability = 0.91

        risk_map = {0: 'rendah', 1: 'sedang', 2: 'tinggi'}
        risk_level = risk_map.get(risk_class, 'rendah')
        recommendation = generate_recommendation(risk_level, height_cm, weight_kg, age_month)

        return jsonify({
            'success': True,
            'predicted_height': round(predicted_height, 2),
            'predicted_probability': round(probability, 4),
            'risk_level': risk_level,
            'recommendation': recommendation
        })

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 400

def parse_features(data):
    return np.array([[
        float(data.get('age_month', 12)),
        float(data.get('weight_kg', 8.5)),
        float(data.get('height_cm', 72.0)),
        float(data.get('birth_weight_gram', 3000)),
        float(data.get('birth_length_cm', 49.0)),
        float(data.get('gestational_age_weeks', 38)),
        float(data.get('mother_age', 28)),
        float(data.get('anc_visits', 4)),
        float(data.get('lila_cm', 23.5))
    ]])

@app.route('/predict/linear-regression', methods=['POST'])
def predict_lr():
    try:
        data = request.json or {}
        features = parse_features(data)

        if lr_model is not None:
            predicted_height = float(lr_model.predict(features)[0])
        else:
            height_cm = float(data.get('height_cm', 72.0))
            predicted_height = round(height_cm + 1.45, 2)

        return jsonify({
            'success': True,
            'model': 'linear_regression',
            'predicted_height': round(predicted_height, 2)
        })

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 400

@app.route('/predict/xgboost', methods=['POST'])
def predict_xgb():
    try:
        data = request.json or {}
        features = parse_features(data)
        
        height_cm = float(data.get('height_cm', 72.0))
        weight_kg = float(data.get('weight_kg', 8.5))
        age_month = float(data.get('age_month', 12))

        if xgb_model is not None:
            risk_class = int(xgb_model.predict(features)[0])
            probs = xgb_model.predict_proba(features)[0]
            probability = float(np.max(probs))
        else:
            birth_weight_gram = float(data.get('birth_weight_gram', 3000))
            lila_cm = float(data.get('lila_cm', 23.5))
            expected_height = 50.0 + (age_month * 1.65)
            height_diff = expected_height - height_cm

            if height_diff > 4.5 or birth_weight_gram < 2500:
                risk_class = 2
                probability = 0.85
            elif height_diff > 2.0 or lila_cm < 23.5:
                risk_class = 1
                probability = 0.62
            else:
                risk_class = 0
                probability = 0.91

        risk_map = {0: 'rendah', 1: 'sedang', 2: 'tinggi'}
        risk_level = risk_map.get(risk_class, 'rendah')
        recommendation = generate_recommendation(risk_level, height_cm, weight_kg, age_month)

        return jsonify({
            'success': True,
            'model': 'xgboost',
            'predicted_probability': round(probability, 4),
            'risk_level': risk_level,
            'recommendation': recommendation
        })

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 400

@app.route('/retrain', methods=['POST'])
def retrain():
    try:
        data = request.json or {}
        records = data.get('records', [])
        
        if not records or len(records) < 10:
            return jsonify({
                'success': False, 
                'message': 'Not enough data to retrain (minimum 10 records needed).'
            }), 400
            
        import pandas as pd
        from sklearn.linear_model import LinearRegression
        from xgboost import XGBClassifier
        
        # Prepare dataset
        df = pd.DataFrame(records)
        
        # Expected columns: age_month, weight_kg, height_cm, birth_weight_gram, birth_length_cm,
        # gestational_age_weeks, mother_age, anc_visits, lila_cm
        feature_cols = [
            'age_month', 'weight_kg', 'height_cm', 'birth_weight_gram', 'birth_length_cm',
            'gestational_age_weeks', 'mother_age', 'anc_visits', 'lila_cm'
        ]
        
        # We need actual labels to train on. 
        # For LR: next_height_cm (or just training on expected growth)
        # For XGB: risk_class (0, 1, 2)
        
        if 'risk_class' not in df.columns or 'actual_height_cm' not in df.columns:
            return jsonify({
                'success': False, 
                'message': 'Dataset must contain risk_class and actual_height_cm for retraining.'
            }), 400
            
        X = df[feature_cols].values
        
        # Train Linear Regression
        y_lr = df['actual_height_cm'].values
        new_lr_model = LinearRegression()
        new_lr_model.fit(X, y_lr)
        
        # Train XGBoost
        y_xgb = df['risk_class'].astype(int).values
        new_xgb_model = XGBClassifier(
            objective='multi:softprob', 
            num_class=3, 
            random_state=42,
            eval_metric='mlogloss'
        )
        new_xgb_model.fit(X, y_xgb)
        
        # Save models
        os.makedirs(MODELS_DIR, exist_ok=True)
        with open(LR_MODEL_PATH, 'wb') as f:
            pickle.dump(new_lr_model, f)
            
        with open(XGB_MODEL_PATH, 'wb') as f:
            pickle.dump(new_xgb_model, f)
            
        # Update global references
        global lr_model, xgb_model
        lr_model = new_lr_model
        xgb_model = new_xgb_model
        
        return jsonify({
            'success': True,
            'message': f'Models successfully retrained on {len(records)} records.'
        })
        
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 400

if __name__ == '__main__':
    port = int(os.environ.get('PORT', 5050))
    app.run(host='0.0.0.0', port=port, debug=True)
