const express = require('express');
const app = express();

app.get('/api/powitanie', (req, res) => {
    // Odpowiadamy formatem JSON
    res.json({ wiadomosc: "Witaj z serwera Node.js!" });
});

app.listen(3000, () => {
    console.log('Serwer działa na porcie 3000');
});
