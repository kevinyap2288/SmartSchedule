from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LinearRegression
from sklearn.ensemble import RandomForestRegressor
import numpy as np
from datetime import datetime, timedelta
import json

app = Flask(__name__)
CORS(app)

# ========== FEATURE 1: Analisis Engagement Audience ==========
@app.route('/analyze_engagement', methods=['POST'])
def analyze_engagement():
    """Menganalisis engagement audience (jam aktif, interaksi, tren topik)"""
    data = request.json
    
    if not data:
        return jsonify({'error': 'No data provided'}), 400
    
    df = pd.DataFrame(data)
    
    # Analisis 1: Clustering jam aktif
    active_hours = df['active_hours'].explode().dropna().values.reshape(-1, 1)
    if len(active_hours) > 0:
        n_clusters = min(3, len(active_hours))
        kmeans = KMeans(n_clusters=n_clusters, random_state=42, n_init=10)
        clusters = kmeans.fit_predict(active_hours)
        optimal_hours = [int(hour[0]) for hour in kmeans.cluster_centers_]
        optimal_hours.sort()
    else:
        optimal_hours = [9, 14, 18]
    
    # Analisis 2: Prediksi interaksi
    interactions = df['interactions'].apply(lambda x: x.get('likes', 0) + x.get('comments', 0) if isinstance(x, dict) else 0)
    if len(interactions) > 1:
        X = np.arange(len(interactions)).reshape(-1, 1)
        y = interactions.values
        model = LinearRegression()
        model.fit(X, y)
        predicted_interactions = max(0, int(model.predict([[len(interactions)]])[0]))
    else:
        predicted_interactions = 100
    
    # Analisis 3: Tren topik
    topics = df['trending_topics'].explode().dropna().tolist()
    if topics:
        try:
            vectorizer = TfidfVectorizer(max_features=5, stop_words='english')
            tfidf_matrix = vectorizer.fit_transform([' '.join(topics)])
            top_topics = vectorizer.get_feature_names_out().tolist()
        except:
            top_topics = list(set(topics))[:5]
    else:
        top_topics = ['fashion', 'tech']
    
    result = {
        'optimal_posting_hours': optimal_hours,
        'predicted_interactions': predicted_interactions,
        'trending_topics': top_topics,
        'insights': f'Posting optimal di jam {optimal_hours}. Prediksi interaksi: {predicted_interactions}. Tren topik: {", ".join(top_topics)}.'
    }
    
    return jsonify(result)

# ========== FEATURE 2: Rekomendasi Waktu Posting ==========
@app.route('/recommend_posting_times', methods=['POST'])
def recommend_posting_times():
    """Memberi rekomendasi waktu terbaik posting di tiap platform"""
    data = request.json
    platform = data.get('platform', 'Instagram')
    engagements = data.get('engagements', [])
    
    if not engagements:
        # Default recommendations per platform
        defaults = {
            'Instagram': [9, 12, 15, 18, 21],
            'TikTok': [18, 19, 20, 21, 22],
            'YouTube': [14, 15, 16, 17, 18],
            'Facebook': [9, 13, 17, 19],
            'Twitter': [8, 12, 17, 20]
        }
        optimal_hours = defaults.get(platform, [9, 14, 18])
    else:
        df = pd.DataFrame(engagements)
        active_hours = df['active_hours'].explode().dropna().values.reshape(-1, 1)
        if len(active_hours) > 0:
            n_clusters = min(5, len(active_hours))
            kmeans = KMeans(n_clusters=n_clusters, random_state=42, n_init=10)
            clusters = kmeans.fit_predict(active_hours)
            optimal_hours = [int(hour[0]) for hour in kmeans.cluster_centers_]
            optimal_hours.sort()
        else:
            optimal_hours = [9, 14, 18]
    
    recommendations = []
    for hour in optimal_hours:
        recommendations.append({
            'hour': hour,
            'time_range': f"{hour:02d}:00 - {(hour+1)%24:02d}:00",
            'confidence': 0.8
        })
    
    return jsonify({
        'platform': platform,
        'recommended_times': recommendations,
        'best_time': f"{optimal_hours[0]:02d}:00" if optimal_hours else "09:00"
    })

# ========== FEATURE 3: Auto-generate Schedule ==========
@app.route('/generate_schedule', methods=['POST'])
def generate_schedule():
    """Auto-generate draft jadwal mingguan/bulanan"""
    data = request.json
    period = data.get('period', 'weekly')  # weekly or monthly
    platforms = data.get('platforms', ['Instagram', 'TikTok'])
    optimal_hours = data.get('optimal_hours', [9, 14, 18])
    start_date = datetime.strptime(data.get('start_date', datetime.now().strftime('%Y-%m-%d')), '%Y-%m-%d')
    
    schedule = []
    days = 7 if period == 'weekly' else 30
    
    for i in range(days):
        date = start_date + timedelta(days=i)
        day_schedule = {
            'date': date.strftime('%Y-%m-%d'),
            'day_name': date.strftime('%A'),
            'posts': []
        }
        
        # Generate 1-3 posts per day
        num_posts = np.random.randint(1, 4)
        for j in range(num_posts):
            platform = np.random.choice(platforms)
            hour = np.random.choice(optimal_hours)
            minute = np.random.randint(0, 60)
            
            post_time = date.replace(hour=hour, minute=minute)
            
            day_schedule['posts'].append({
                'platform': platform,
                'scheduled_time': post_time.strftime('%Y-%m-%d %H:%M:%S'),
                'content_suggestion': f'Post untuk {platform} - {date.strftime("%A, %d %B %Y")}',
                'content_type': np.random.choice(['Video Pendek', 'Reels', 'Foto', 'Story'])
            })
        
        schedule.append(day_schedule)
    
    return jsonify({
        'period': period,
        'start_date': start_date.strftime('%Y-%m-%d'),
        'end_date': (start_date + timedelta(days=days-1)).strftime('%Y-%m-%d'),
        'schedule': schedule
    })

# ========== FEATURE 4: Prediksi Performa Konten ==========
@app.route('/predict_performance', methods=['POST'])
def predict_performance():
    """AI memprediksi performa konten sebelum diposting"""
    data = request.json
    platform = data.get('platform', 'Instagram')
    content_type = data.get('content_type', 'Foto')
    historical_data = data.get('historical_data', [])
    
    if not historical_data:
        # Default predictions
        defaults = {
            'Instagram': {'likes': 5000, 'comments': 200, 'reach': 10000},
            'TikTok': {'likes': 10000, 'comments': 500, 'reach': 50000},
            'YouTube': {'likes': 2000, 'comments': 100, 'reach': 15000}
        }
        prediction = defaults.get(platform, {'likes': 1000, 'comments': 50, 'reach': 5000})
    else:
        df = pd.DataFrame(historical_data)
        
        # Train model untuk prediksi
        features = ['likes', 'comments', 'shares']
        if all(col in df.columns for col in features):
            X = df[features].values
            y_likes = df['likes'].values if 'likes' in df.columns else np.zeros(len(df))
            y_comments = df['comments'].values if 'comments' in df.columns else np.zeros(len(df))
            y_reach = df['reach'].values if 'reach' in df.columns else np.zeros(len(df))
            
            model_likes = RandomForestRegressor(n_estimators=10, random_state=42)
            model_comments = RandomForestRegressor(n_estimators=10, random_state=42)
            model_reach = RandomForestRegressor(n_estimators=10, random_state=42)
            
            if len(X) > 0:
                model_likes.fit(X, y_likes)
                model_comments.fit(X, y_comments)
                model_reach.fit(X, y_reach)
                
                # Predict dengan rata-rata fitur historis
                avg_features = X.mean(axis=0).reshape(1, -1)
                predicted_likes = max(0, int(model_likes.predict(avg_features)[0]))
                predicted_comments = max(0, int(model_comments.predict(avg_features)[0]))
                predicted_reach = max(0, int(model_reach.predict(avg_features)[0]))
            else:
                predicted_likes, predicted_comments, predicted_reach = 1000, 50, 5000
        else:
            # Fallback: average dari historical data
            predicted_likes = int(df.get('likes', pd.Series([1000])).mean())
            predicted_comments = int(df.get('comments', pd.Series([50])).mean())
            predicted_reach = int(df.get('reach', pd.Series([5000])).mean())
        
        prediction = {
            'likes': predicted_likes,
            'comments': predicted_comments,
            'reach': predicted_reach,
            'engagement_rate': round((predicted_likes + predicted_comments) / max(predicted_reach, 1) * 100, 2)
        }
    
    # Adjust berdasarkan content type
    multipliers = {
        'Video Pendek': 1.2,
        'Reels': 1.5,
        'Foto': 1.0,
        'Story': 0.8
    }
    multiplier = multipliers.get(content_type, 1.0)
    
    prediction = {
        'likes': int(prediction.get('likes', 1000) * multiplier),
        'comments': int(prediction.get('comments', 50) * multiplier),
        'reach': int(prediction.get('reach', 5000) * multiplier),
        'engagement_rate': round((prediction.get('likes', 1000) + prediction.get('comments', 50)) / max(prediction.get('reach', 5000), 1) * 100, 2)
    }
    
    return jsonify({
        'platform': platform,
        'content_type': content_type,
        'predicted_performance': prediction,
        'confidence': 0.75
    })

# ========== FEATURE 5: Perbandingan Performa Campaign ==========
@app.route('/compare_campaigns', methods=['POST'])
def compare_campaigns():
    """Membandingkan performa tiap campaign/brand deal"""
    data = request.json
    campaigns = data.get('campaigns', [])
    
    if not campaigns:
        return jsonify({'error': 'No campaigns provided'}), 400
    
    comparisons = []
    for campaign in campaigns:
        metrics = campaign.get('performance_metrics', {})
        roi = campaign.get('budget', 0) / max(metrics.get('reach', 1), 1) * 1000 if campaign.get('budget', 0) > 0 else 0
        
        comparisons.append({
            'campaign_id': campaign.get('id'),
            'campaign_name': campaign.get('name'),
            'brand': campaign.get('brand'),
            'metrics': metrics,
            'roi': round(roi, 2),
            'efficiency_score': round((metrics.get('engagement_rate', 0) + metrics.get('conversions', 0)) / 2, 2)
        })
    
    # Sort by efficiency score
    comparisons.sort(key=lambda x: x['efficiency_score'], reverse=True)
    
    best_campaign = comparisons[0] if comparisons else None
    
    return jsonify({
        'comparisons': comparisons,
        'best_campaign': best_campaign,
        'insights': f"Campaign terbaik: {best_campaign['campaign_name']} dengan efficiency score {best_campaign['efficiency_score']}" if best_campaign else "No campaigns to compare"
    })

# ========== FEATURE 6: Insight Jenis Konten ==========
@app.route('/content_insights', methods=['POST'])
def content_insights():
    """Memberi insight jenis konten yang paling efektif"""
    data = request.json
    posts = data.get('posts', [])
    
    if not posts:
        return jsonify({'error': 'No posts provided'}), 400
    
    df = pd.DataFrame(posts)
    
    # Group by content type
    content_analysis = {}
    for content_type in df['content_type'].unique():
        type_posts = df[df['content_type'] == content_type]
        avg_engagement = type_posts['engagement_rate'].mean() if 'engagement_rate' in type_posts.columns else 0
        avg_reach = type_posts['reach'].mean() if 'reach' in type_posts.columns else 0
        
        content_analysis[content_type] = {
            'avg_engagement_rate': round(avg_engagement, 2),
            'avg_reach': round(avg_reach, 0),
            'post_count': len(type_posts),
            'total_likes': int(type_posts['likes'].sum() if 'likes' in type_posts.columns else 0)
        }
    
    # Find most effective
    most_effective = max(content_analysis.items(), key=lambda x: x[1]['avg_engagement_rate']) if content_analysis else None
    
    return jsonify({
        'content_analysis': content_analysis,
        'most_effective_type': most_effective[0] if most_effective else None,
        'recommendations': {
            'best_for_engagement': most_effective[0] if most_effective else 'N/A',
            'insight': f"Konten {most_effective[0]} memiliki engagement rate tertinggi: {most_effective[1]['avg_engagement_rate']}%" if most_effective else "No data available"
        }
    })

# ========== FEATURE 9: Forecasting Pendapatan ==========
@app.route('/forecast_revenue', methods=['POST'])
def forecast_revenue():
    """Forecasting: memprediksi pendapatan bulan depan"""
    data = request.json
    transactions = data.get('transactions', [])
    campaigns = data.get('campaigns', [])
    engagement_trend = data.get('engagement_trend', 0)  # growth rate
    
    if not transactions:
        return jsonify({'error': 'No transaction data provided'}), 400
    
    df = pd.DataFrame(transactions)
    income_df = df[df['type'] == 'income']
    
    # Calculate monthly income trend
    income_df['month'] = pd.to_datetime(income_df['date']).dt.to_period('M')
    monthly_income = income_df.groupby('month')['amount'].sum()
    
    if len(monthly_income) > 1:
        # Linear regression untuk forecast
        X = np.arange(len(monthly_income)).reshape(-1, 1)
        y = monthly_income.values
        model = LinearRegression()
        model.fit(X, y)
        
        # Predict next month
        next_month_prediction = model.predict([[len(monthly_income)]])[0]
        
        # Adjust dengan engagement trend dan active campaigns
        active_campaigns_value = sum([c.get('budget', 0) for c in campaigns if c.get('status') == 'active'])
        engagement_adjustment = 1 + (engagement_trend / 100) if engagement_trend else 1
        
        forecast = max(0, (next_month_prediction + active_campaigns_value * 0.3) * engagement_adjustment)
    else:
        # Fallback: average * growth
        avg_income = income_df['amount'].mean() if len(income_df) > 0 else 0
        forecast = avg_income * (1 + engagement_trend / 100) if engagement_trend else avg_income
    
    # Breakdown by source
    source_breakdown = income_df.groupby('source')['amount'].sum().to_dict()
    
    return jsonify({
        'forecasted_revenue': round(float(forecast), 2),
        'current_month_avg': round(float(monthly_income.mean() if len(monthly_income) > 0 else 0), 2),
        'growth_rate': round(float(engagement_trend), 2) if engagement_trend else 0,
        'source_breakdown': {k: round(float(v), 2) for k, v in source_breakdown.items()},
        'confidence': 0.7
    })

# ========== FEATURE 8: Generate Financial Report ==========
@app.route('/generate_financial_report', methods=['POST'])
def generate_financial_report():
    """AI membuat laporan keuangan otomatis"""
    data = request.json
    transactions = data.get('transactions', [])
    period = data.get('period', 'monthly')
    
    if not transactions:
        return jsonify({'error': 'No transaction data provided'}), 400
    
    df = pd.DataFrame(transactions)
    
    # Calculate totals
    income = df[df['type'] == 'income']['amount'].sum()
    expenses = df[df['type'] == 'expense']['amount'].sum()
    net_profit = income - expenses
    
    # Breakdown by source
    income_breakdown = df[df['type'] == 'income'].groupby('source')['amount'].sum().to_dict()
    expense_breakdown = df[df['type'] == 'expense'].groupby('source')['amount'].sum().to_dict()
    
    # Forecast next period (simplified)
    income_df = df[df['type'] == 'income']
    if len(income_df) > 0:
        income_df['month'] = pd.to_datetime(income_df['date']).dt.to_period('M')
        monthly_income = income_df.groupby('month')['amount'].sum()
        
        if len(monthly_income) > 1:
            X = np.arange(len(monthly_income)).reshape(-1, 1)
            y = monthly_income.values
            model = LinearRegression()
            model.fit(X, y)
            forecast_data = {'forecasted_revenue': round(float(model.predict([[len(monthly_income)]])[0]), 2)}
        else:
            forecast_data = {'forecasted_revenue': round(float(income), 2)}
    else:
        forecast_data = {'forecasted_revenue': round(float(income), 2)}
    
    report = {
        'period': period,
        'total_income': round(float(income), 2),
        'total_expenses': round(float(expenses), 2),
        'net_profit': round(float(net_profit), 2),
        'breakdown': {
            'income': {k: round(float(v), 2) for k, v in income_breakdown.items()},
            'expenses': {k: round(float(v), 2) for k, v in expense_breakdown.items()}
        },
        'forecast': forecast_data,
        'insights': f"Net profit: {round(float(net_profit), 2)}. Income utama dari {max(income_breakdown.items(), key=lambda x: x[1])[0] if income_breakdown else 'N/A'}"
    }
    
    return jsonify(report)

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)
