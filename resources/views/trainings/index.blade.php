<!doctype html>
<html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SportTrack — тренування</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f2f5fa;color:#19263b;font:15px Arial,sans-serif}.wrap{max-width:1050px;margin:35px auto;padding:0 16px}
.hero{background:linear-gradient(120deg,#142b4c,#2864bd);color:white;padding:28px;border-radius:20px}.hero h1{margin:0 0 8px;font-size:30px}.hero p{margin:0;color:#d6e5ff}
.grid{display:grid;grid-template-columns:340px 1fr;gap:20px;margin-top:20px}.panel{background:white;padding:22px;border-radius:17px;box-shadow:0 8px 28px #142b4c0b}
h2{font-size:20px;margin:0 0 17px}label{display:block;font-weight:bold;font-size:13px;margin:12px 0 6px}input,select,textarea{width:100%;padding:11px;border:1px solid #d8e0ea;border-radius:9px;font:inherit}textarea{min-height:72px}.row{display:grid;grid-template-columns:1fr 1fr;gap:10px}button{width:100%;margin-top:16px;padding:13px;background:#2864d7;color:white;border:0;border-radius:9px;font-weight:bold}.success{padding:12px;background:#e8f8ed;color:#17683b;border-radius:9px;margin-bottom:12px}.error{color:#b42318;font-size:12px;margin-top:4px}.item{padding:15px 0;border-bottom:1px solid #edf0f4}.item:last-child{border:0}.top{display:flex;justify-content:space-between;gap:10px}.tag{background:#eaf1ff;color:#2454a6;padding:5px 9px;border-radius:30px;font-size:12px}.muted{color:#748198;font-size:13px;margin-top:7px}.notes{margin-top:7px}.pagination{margin-top:15px}.pagination a,.pagination span{margin-right:8px;color:#2454a6}
@media(max-width:760px){.grid{grid-template-columns:1fr}.wrap{margin:18px auto}.hero h1{font-size:26px}}
</style></head><body><main class="wrap">
<header class="hero"><h1>SportTrack</h1><p>Облік та планування спортивних тренувань</p></header>
<div class="grid"><section class="panel"><h2>Додати тренування</h2>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('trainings.store') }}">@csrf
<label>Назва тренування</label><input name="title" value="{{ old('title') }}" placeholder="Наприклад, Тренування ніг">@error('title')<div class="error">{{ $message }}</div>@enderror
<label>Тип тренування</label><select name="training_type"><option value="">Оберіть тип</option>@foreach(['Силове','Кардіо','Розтяжка','Інше'] as $type)<option value="{{ $type }}" @selected(old('training_type')===$type)>{{ $type }}</option>@endforeach</select>@error('training_type')<div class="error">{{ $message }}</div>@enderror
<label>Дата</label><input type="date" name="training_date" value="{{ old('training_date', now()->toDateString()) }}">@error('training_date')<div class="error">{{ $message }}</div>@enderror
<label>Тривалість (хвилин)</label><input type="number" min="1" max="600" name="duration_minutes" value="{{ old('duration_minutes') }}" placeholder="60">@error('duration_minutes')<div class="error">{{ $message }}</div>@enderror
<div class="row"><div><label>Підходи</label><input type="number" min="1" name="sets" value="{{ old('sets') }}"></div><div><label>Повторення</label><input type="number" min="1" name="repetitions" value="{{ old('repetitions') }}"></div></div>
@error('sets')<div class="error">{{ $message }}</div>@enderror @error('repetitions')<div class="error">{{ $message }}</div>@enderror
<label>Нотатки</label><textarea name="notes" placeholder="Додаткова інформація...">{{ old('notes') }}</textarea>@error('notes')<div class="error">{{ $message }}</div>@enderror
<button type="submit">Зберегти тренування</button></form></section>
<section class="panel"><h2>Останні 10 тренувань</h2>
@forelse($trainings as $training)<article class="item"><div class="top"><strong>{{ $training->title }}</strong><span class="tag">{{ $training->training_type }}</span></div>
<div class="muted">{{ $training->training_date->format('d.m.Y') }} · {{ $training->duration_minutes }} хвилин @if($training->sets) · {{ $training->sets }} підходів @endif @if($training->repetitions) · {{ $training->repetitions }} повторень @endif</div>
@if($training->notes)<div class="notes">{{ $training->notes }}</div>@endif</article>
@empty<p class="muted">Поки що тренувань немає. Додайте перше за допомогою форми.</p>@endforelse
<div class="pagination">{{ $trainings->links() }}</div></section></div></main></body></html>
