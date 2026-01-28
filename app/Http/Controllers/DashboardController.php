<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Study;
use Carbon\Carbon;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
   public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::today()->startOfWeek();
        $weekEnd = Carbon::today()->endOfWeek();
        $monthStart = Carbon::today()->startOfMonth();
        $monthEnd = Carbon::today()->endOfMonth();

        // Estadísticas principales
        $totalPatients = Patient::count();
        $todayAppointments = Appointment::whereDate('appointment_date', $today)->count();
        $weekAppointments = Appointment::whereBetween('appointment_date', [$weekStart, $weekEnd])->count();
        $monthAppointments = Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])->count();

        // Consultas del mes
        $monthConsultations = Consultation::whereBetween('consultation_date', [$monthStart, $monthEnd])->count();

        // Estudios recientes
        $recentStudies = Study::with('patient')->latest()->take(5)->get();

        // Ingresos del mes
        $monthlyIncome = Consultation::whereBetween('consultation_date', [$monthStart, $monthEnd])
                                    ->where('payment_received', true)
                                    ->sum('fee');

        // Citas de hoy
        $todayAppointmentsList = Appointment::with('patient')
            ->whereDate('appointment_date', $today)
            ->orderBy('appointment_date')
            ->get();

        // Próximas citas (próximos 7 días)
        $upcomingAppointments = Appointment::with('patient')
            ->whereBetween('appointment_date', [$today->copy()->addDay(), $today->copy()->addDays(7)])
            ->where('status', 'scheduled')
            ->orderBy('appointment_date')
            ->take(5)
            ->get();

        // Pacientes recientes
        $recentPatients = Patient::latest()->take(5)->get();

        // Consultas recientes
        $recentConsultations = Consultation::with('patient')
            ->latest()
            ->take(5)
            ->get();

        // Datos para gráficos
        $appointmentsChartData = $this->getAppointmentsChartData();
        $consultationsChartData = $this->getConsultationsChartData();
        $incomeChartData = $this->getIncomeChartData();

        return view('dashboard', compact(
            'totalPatients',
            'todayAppointments',
            'weekAppointments',
            'monthAppointments',
            'monthConsultations',
            'recentStudies',
            'monthlyIncome',
            'todayAppointmentsList',
            'upcomingAppointments',
            'recentPatients',
            'recentConsultations',
            'appointmentsChartData',
            'consultationsChartData',
            'incomeChartData'
        ));
    }

    private function getAppointmentsChartData()
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');

            $count = Appointment::whereDate('appointment_date', $date)->count();
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getConsultationsChartData()
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');

            $count = Consultation::whereDate('consultation_date', $date)->count();
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getIncomeChartData()
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');

            $income = Consultation::whereDate('consultation_date', $date)
                                 ->where('payment_received', true)
                                 ->sum('fee');
            $data[] = $income;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
