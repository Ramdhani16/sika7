<?php

class DashboardController
{
    public function __construct(private DashboardModel $model) {}

    public function index(): void
    {
        $totals = $this->model->totals();
        $perProdi = $this->model->perProdi();
        $terbaru = $this->model->terbaru();
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}
