from flask import Flask, jsonify

app = Flask(__name__)

@app.route('/api/powitanie')
def powitanie():
    # Zwracamy słownik, który Flask sam zamieni na JSON
    return jsonify({"wiadomosc": "Witaj z serwera Python (Flask)!"})

if __name__ == '__main__':
    app.run(port=5000)
