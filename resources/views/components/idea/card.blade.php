

<a
  href="{{route('ideas.show', $idea->id)}}" {{ $attributes(['class'=>'border  rounded-lg bg-card hover:border-white/20 hover:bg-card/10 hover:shadow-lg shadow-olive-500/30 md:text-sm overflow-hidden group'
])}} >

  <img src="{{$idea->image_path ? asset('storage/' . $idea->image_path) : 'https://placehold.net/default.svg' }}" class="w-full h-48 rounded-t-lg object-cover group-hover:scale-105 transition-transform duration-600 "/>
<div class="p-4">
  <h3 class="text-foreground text-lg mb-2">{{$idea->title}}</h3>

  <x-idea.status-label :status="$idea->status"/>
  <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
  <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
</div>
</a>
{{--<div class="max-w-7xl mx-auto mt-4 mb-8">
  <div class="card p-5">
    <h2 class="font-bold text-white mb-4 text-sm uppercase tracking-wider">🗺️ Ruta de Aprendizaje: Experimentos Sugeridos</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <div class="card-inner p-3 border-l-4 border-amber-400">
        <div class="text-amber-400 font-bold text-xs mb-1">① Mecanismo Básico</div>
        <p class="text-xs text-slate-400">Carga el escenario <strong class="text-white">"Balanceado"</strong> y observa cómo las ideas fluyen naturalmente entre etapas.</p>
      </div>
      <div class="card-inner p-3 border-l-4 border-blue-400">
        <div class="text-blue-400 font-bold text-xs mb-1">② Efecto Cuello de Botella</div>
        <p class="text-xs text-slate-400">Reduce el WIP a 2 y aumenta la llegada a 8. ¿Qué le pasa a la cola de pendientes?</p>
      </div>
      <div class="card-inner p-3 border-l-4 border-red-400">
        <div class="text-red-400 font-bold text-xs mb-1">③ Impacto de Bloqueos</div>
        <p class="text-xs text-slate-400">Sube el bloqueo al 50% con desbloqueo lento. Observa cómo el sistema se paraliza gradualmente.</p>
      </div>
      <div class="card-inner p-3 border-l-4 border-green-400">
        <div class="text-green-400 font-bold text-xs mb-1">④ Optimización Total</div>
        <p class="text-xs text-slate-400">Encuentra la combinación de parámetros que maximiza el throughput con mínimos bloqueos.</p>
      </div>
    </div>  --}}
