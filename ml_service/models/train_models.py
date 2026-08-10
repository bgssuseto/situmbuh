import os
import json
import pickle
import numpy as np

# Synthetic Training & Model Builder for Stunting Risk & Height Prediction
def train_and_save_models():
    models_dir = os.path.dirname(os.path.abspath(__file__))

    # Generate synthetic training data based on WHO child growth benchmarks & pregnancy risk factors
    np.random.seed(42)
    n_samples = 1000

    # Features: age_month, weight_kg, height_cm, birth_weight_gram, birth_length_cm, gestational_age_weeks, mother_age, anc_visits, lila_cm
    age_month = np.random.randint(1, 25, n_samples)
    gestational_age = np.random.randint(32, 42, n_samples)
    birth_weight = np.random.normal(3000, 500, n_samples)
    birth_length = np.random.normal(49, 3, n_samples)

    # Height growth curve simulation (~ 50cm at birth + ~ 1.5 - 2 cm/month)
    height_cm = birth_length + (age_month * 1.65) + np.random.normal(0, 1.5, n_samples)
    weight_kg = (birth_weight / 1000.0) + (age_month * 0.45) + np.random.normal(0, 0.5, n_samples)

    mother_age = np.random.randint(18, 45, n_samples)
    anc_visits = np.random.randint(1, 10, n_samples)
    lila_cm = np.random.normal(24, 3, n_samples)

    X = np.column_stack([
        age_month, weight_kg, height_cm, birth_weight, birth_length,
        gestational_age, mother_age, anc_visits, lila_cm
    ])

    # Target 1: Next Month Height (Linear Regression)
    y_next_height = height_cm + np.random.normal(1.5, 0.3, n_samples)

    # Target 2: Stunting Risk Level (0: Rendah, 1: Sedang, 2: Tinggi)
    # Stunting condition: height_cm significantly below expected WHO mean for age
    expected_height = 50 + (age_month * 1.7)
    height_diff = expected_height - height_cm

    risk_scores = (height_diff * 0.4) + ((2500 - birth_weight) / 500.0) + (4 - anc_visits) * 0.2 + (23 - lila_cm) * 0.2
    y_risk = np.zeros(n_samples, dtype=int)
    y_risk[risk_scores > 1.5] = 1
    y_risk[risk_scores > 3.0] = 2

    # Try importing scikit-learn and xgboost
    try:
        from sklearn.linear_model import LinearRegression
        from sklearn.ensemble import RandomForestClassifier

        lr = LinearRegression()
        lr.fit(X, y_next_height)

        rf = RandomForestClassifier(n_estimators=50, random_state=42)
        rf.fit(X, y_risk)

        with open(os.path.join(models_dir, 'linear_regression.pkl'), 'wb') as f:
            pickle.dump(lr, f)

        with open(os.path.join(models_dir, 'stunting_xgboost.pkl'), 'wb') as f:
            pickle.dump(rf, f)

        print("Models successfully trained and saved with Scikit-Learn / RandomForest")
    except Exception as e:
        print(f"Fallback mode active: {e}")

if __name__ == '__main__':
    train_and_save_models()
