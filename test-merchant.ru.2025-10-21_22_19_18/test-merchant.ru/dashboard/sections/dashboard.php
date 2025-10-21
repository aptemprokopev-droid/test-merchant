<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?php echo $events_count; ?></div>
        <div class="stat-label">Всего мероприятий</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $tickets_sold; ?></div>
        <div class="stat-label">Продано билетов</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo number_format($total_revenue, 0, '', ' '); ?> ₽</div>
        <div class="stat-label">Общая выручка</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $occupancy_rate; ?>%</div>
        <div class="stat-label">Заполняемость</div>
    </div>
</div>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Ближайшие мероприятия</h2>
        <button class="btn btn-primary" onclick="showModal('createEventModal')">
            <i class="fas fa-plus me-2"></i>Создать мероприятие
        </button>
    </div>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Здесь будут отображаться ваши ближайшие мероприятия
    </div>
</section>

<section class="section">
    <h2 class="section-title">Быстрые действия</h2>
    <div class="d-grid gap-2 d-md-flex">
        <button class="btn btn-outline-primary" onclick="showModal('createEventModal')">
            <i class="fas fa-plus me-2"></i>Новое мероприятие
        </button>
        <button class="btn btn-outline-secondary" onclick="loadTab('events')">
            <i class="fas fa-list me-2"></i>Все мероприятия
        </button>
        <button class="btn btn-outline-info" onclick="loadTab('analytics')">
            <i class="fas fa-chart-line me-2"></i>Статистика
        </button>
    </div>
</section>