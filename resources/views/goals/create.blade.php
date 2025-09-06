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

.container-goal {
    max-width: 600px;
    margin: 50px auto;
    padding: 40px 30px;
    background: rgba(15,15,40,0.85);
    border-radius: 20px;
    box-shadow: 0 0 20px #22c55e;
}

.container-goal h1 {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 900;
    color: #22c55e;
    text-shadow: 0 0 8px #22c55e, 0 0 20px #38bdf8;
    margin-bottom: 30px;
}

.container-goal label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #a5f3fc;
}

.container-goal select,
.container-goal input,
.container-goal textarea {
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

.container-goal select:focus,
.container-goal input:focus,
.container-goal textarea:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 12px #38bdf8;
}

.container-goal button {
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

.container-goal button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px #22c55e, 0 0 20px #3b82f6 inset;
}
</style>

<div class="container-goal">
    <h1>Create Goal</h1>
    <form action="{{ route('goals.store') }}" method="POST">
        @csrf
        <label>Goal Type</label>
        <select name="type" required>
            <option value="">Select goal</option>
            <option value="steps">Steps</option>
            <option value="calories">Calories</option>
            <option value="sleep">Sleep (hours)</option>
            <option value="weight">Weight (kg)</option>
        </select>

        <label>Target Value</label>
        <input type="number" name="target_value" step="0.01" placeholder="Enter target value" required>

        <label>End Date</label>
        <input type="date" name="end_date" required>

        <label>Description (optional)</label>
        <textarea name="description" rows="3" placeholder="Add a description">{{ old('description') }}</textarea>

        <button type="submit">Create Goal</button>
    </form>
</div>
@endsection
