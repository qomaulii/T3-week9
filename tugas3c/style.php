<?php
header("Content-type: text/css; charset: UTF-8");
?>

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e8f5e9, #fce4ec);
    margin: 0;
    padding: 20px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 90%;
    max-width: 1000px;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
}

h2 {
    color: #2e7d32;
    margin-bottom: 25px;
    font-size: 24px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

th {
    background-color: #43a047;
    color: white;
    padding: 15px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
}

td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
    font-size: 15px;
}

td:nth-child(3) {
    text-align: left;
}

tr:nth-child(even) {
    background: #fcfcfc;
}

tr:hover {
    background: #fce4ec;
}

.kurang {
    background-color: #e16868 !important; 
}

.kurang td {
    border-bottom: 1px solid #f8bbd0;
}

.kurang:hover {
    background-color: #c45353 !important;
}

.rata-rata {
    display: inline-block;
    background: #e8f5e9;
    color: #2e7d32;
    padding: 15px 35px;
    border-radius: 50px;
    font-size: 18px;
    font-weight: bold;
    border: 2px solid #c8e6c9;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}