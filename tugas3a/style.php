<?php
header("Content-type: text/css; charset: UTF-8");
?>

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e8f5e9, #fce4ec);
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

.nav {
    text-align: center;
    margin-top: 40px; 
}

.nav a {
    display: inline-block;
    margin: 0 10px;
    text-decoration: none;
    color: #2e7d32;
    font-weight: bold;
    padding: 12px 25px;
    border-radius: 25px;
    background: white; 
    box-shadow: 0 4px 10px rgba(0,0,0,0.08); 
    transition: 0.3s ease;
}

.nav a:hover {
    background: #fce4ec;
    color: #ec407a;
    transform: translateY(-3px); /* Efek terangkat saat disentuh */
    box-shadow: 0 6px 15px rgba(236, 64, 122, 0.2);
}
/* ------------------------- */

.box {
    width: 420px;
    margin: 30px auto 40px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
}

h2 { color: #2e7d32; }

input, select {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

input:focus, select:focus {
    border-color: #ec407a;
    outline: none;
    box-shadow: 0 0 5px rgba(236,64,122,0.4);
}

button {
    width: 90%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #43a047, #ec407a);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

.hasil {
    margin-top: 20px;
    padding: 15px;
    background: #e8f5e9;
    border-radius: 8px;
    color: #2e7d32;
    font-weight: bold;
}

.error {
    margin-top: 20px;
    padding: 15px;
    background: #fdecea;
    border-radius: 8px;
    color: red;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

th {
    background: #43a047;
    color: white;
    padding: 10px;
}

td, th {
    padding: 10px;
    border: 1px solid #ddd;
}

tr:nth-child(even) {
    background: #f9f9f9;
}