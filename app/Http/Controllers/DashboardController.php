<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            ['label' => 'Usuários', 'value' => '1.234', 'icon' => '👥'],
            ['label' => 'Vendas', 'value' => 'R$ 12.345', 'icon' => '💰'],
            ['label' => 'Pedidos', 'value' => '567', 'icon' => '📦'],
            ['label' => 'Taxa', 'value' => '98.5%', 'icon' => '📈'],
        ];

        $recentActivity = [
            ['user' => 'João Silva', 'action' => 'criou pedido', 'time' => '2 min atrás'],
            ['user' => 'Maria Santos', 'action' => 'atualizou perfil', 'time' => '15 min atrás'],
            ['user' => 'Pedro Costa', 'action' => 'fez login', 'time' => '1 hora atrás'],
        ];

        return view('dashboard', compact('stats', 'recentActivity'));
    }
}