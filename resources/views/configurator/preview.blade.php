<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Excel Upload Preview</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .box {
            border: 1px solid #ddd;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 0.4rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
    </style>
</head>

<body>
    <h1>Configurator en Excel Upload Test</h1>

    @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="box" style="color: red;">{{ $errors->first() }}</div>
    @endif

    <div class="box">
        <h3>1. Upload Excel Spreadsheet (.xlsx)</h3>
        <form action="{{ route('configure.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="spreadsheet" accept=".xlsx,.xls" required>
            <button type="submit">Uploaden en importeren</button>
        </form>
    </div>

    <div class="box">
        <h3>2. Selecteer Machine</h3>
        <form method="GET" action="{{ route('configure.index') }}">
            <select name="article" onchange="this.form.submit()">
                <option value="">-- Selecteer een machine --</option>
                @foreach($machines as $machine)
                <option value="{{ $machine->article_number }}" @selected($selectedMachine?->id === $machine->id)>
                    {{ $machine->model_name }} ({{ $machine->article_number }}) - €{{ number_format($machine->base_price, 2) }}
                </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($selectedMachine)
    <div class="box">
        <h2>{{ $selectedMachine->model_name }} — Base Price: €{{ number_format($selectedMachine->base_price, 2) }}</h2>

        <h3>Factory Options</h3>
        @forelse($groupedOptions as $category => $options)
        <h4>{{ $category ?: 'Uncategorized' }}</h4>
        @foreach($options as $option)
        <div class="item">
            @if($option->pivot->is_standard)
            <span>
                {{ $option->name }}</strong> <small>({{ $option->article_number }})</small>
                <input type="hidden" name="options[]" value="{{ $option->id }}">
            </span>
            <span style="color: #166534; font-weight: 600;">Standaard (Inbegrepen)</span>
            @else
            <label>
                <input type="checkbox" name="options[]" value="{{ $option->id }}">
                {{ $option->name }} <small>({{ $option->article_number }})</small>
            </label>
            <span>€{{ number_format($option->price, 2) }}</span>
            @endif
        </div>
        @endforeach
        @empty
        <p>No factory options linked to this machine.</p>
        @endforelse

        <h3 style="margin-top: 1.5rem;">Attachments</h3>
        @forelse($attachments as $attachment)
        <div class="item">
            <label>
                <input type="checkbox">
                {{ $attachment->name }} <small>({{ $attachment->article_number }})</small>
            </label>
            <span>€{{ number_format($attachment->price, 2) }}</span>
        </div>
        @empty
        <p>No attachments linked to this machine.</p>
        @endforelse
    </div>
    @endif
</body>

</html>