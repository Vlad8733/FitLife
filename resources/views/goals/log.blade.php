@extends('layouts.app')

@section('content')
<style>
html, body {
    margin: 0;
    padding: 0;
    background: #000;
    font-family: 'Orbitron', sans-serif;
    color: #d1fae5;
}

.container-log {
    max-width: 600px;
    margin: 50px auto;
    padding: 40px 30px;
    background: rgba(15,15,40,0.85);
    border-radius: 20px;
    box-shadow: 0 0 20px #22c55e;
}

.container-log h1 {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 900;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
    margin-bottom: 30px;
}

.container-log label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #a5f3fc;
}

.container-log input {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #22c55e;
    background: rgba(0,0,20,0.8);
    color: #d1fae5;
    font-size: 1rem;
    margin-bottom: 15px;
    box-shadow: 0 0 8px #22c55e inset;
}

.container-log input:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 12px #38bdf8;
}

.container-log button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg,#22c55e,#3b82f6);
    color: #000;
    font-weight: 600;
    border-radius: 12px;
    font-size: 1rem;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
    text-transform: uppercase;
}

.container-log button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px #22c55e, 0 0 20px #3b82f6 inset;
}
</style>

<div class="container-log">
    <h1>Log Progress for {{ ucfirst($goal->type) }}</h1>
    <form action="{{ route('goals.storeLog', $goal) }}" method="POST">
        @csrf
        <label>Today's Value</label>
        <input type="number" name="value" step="0.01" placeholder="Enter today's value" required>
        <button type="submit">Submit</button>
    </form>
</div>
@endsection
