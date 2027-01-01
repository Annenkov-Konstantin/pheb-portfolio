import express from 'express';
import cors from 'cors';

const app = express();

// Используем middleware cors
app.use(cors());

app.get('/', (req, res) => {
    res.send('Hello, world!');
});

app.listen(3000, () => {
    console.log('Server is running on port 3000');
});
