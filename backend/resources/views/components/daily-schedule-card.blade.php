<div class="card">
    <div class="card-header">
        
    </div>
    <div id="daily-schedule-app">
    
    </div>
    <div class="card-body">
        <div 
            data-component="daily-schedule"
            data-user-id="{{ Auth::id() ?? 1 }}"
            data-date="{{ now()->format('Y-m-d') }}"
            data-api-url="{{ route('api.schedule.daily') }}"
        ></div>
    </div>
</div>