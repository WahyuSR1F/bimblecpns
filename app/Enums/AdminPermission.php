<?php

namespace App\Enums;

enum AdminPermission: string
{
    case DashboardView = 'dashboard.view';
    case ReportsView = 'reports.view';
    case QuestionsView = 'questions.view';
    case QuestionsManage = 'questions.manage';
    case PackagesView = 'packages.view';
    case PackagesManage = 'packages.manage';
    case EventsView = 'events.view';
    case EventsManage = 'events.manage';
    case ParticipantsView = 'participants.view';
    case ParticipantsManage = 'participants.manage';
    case TransactionsView = 'transactions.view';
    case TransactionsManage = 'transactions.manage';
    case RolesView = 'roles.view';
    case RolesManage = 'roles.manage';
    case PassingGradesView = 'passing_grades.view';
    case PassingGradesManage = 'passing_grades.manage';
    case AuditLogsView = 'audit_logs.view';
    case AuditLogsManage = 'audit_logs.manage';
    case FlyersView = 'flyers.view';
    case FlyersManage = 'flyers.manage';

    public function module(): string
    {
        return match ($this) {
            self::DashboardView, self::ReportsView => 'Dashboard & Laporan',
            self::QuestionsView, self::QuestionsManage => 'Bank Soal & Pembahasan',
            self::PackagesView, self::PackagesManage => 'Paket Belajar & Member',
            self::EventsView, self::EventsManage => 'Event & Challenge',
            self::ParticipantsView, self::ParticipantsManage => 'Data Peserta',
            self::TransactionsView, self::TransactionsManage => 'Transaksi & Langganan',
            self::RolesView, self::RolesManage => 'Hak Akses & Peran',
            self::PassingGradesView, self::PassingGradesManage => 'Passing Grade & Kategori',
            self::AuditLogsView, self::AuditLogsManage => 'Log Audit & Anti-Cheat',
            self::FlyersView, self::FlyersManage => 'Flayer & Promo',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::DashboardView => 'Lihat dashboard',
            self::ReportsView => 'Lihat laporan & analitik',
            self::QuestionsView => 'Lihat bank soal',
            self::QuestionsManage => 'Kelola butir soal & pembahasan',
            self::PackagesView => 'Lihat paket belajar',
            self::PackagesManage => 'Kelola paket & harga',
            self::EventsView => 'Lihat event & challenge',
            self::EventsManage => 'Kelola event & challenge',
            self::ParticipantsView => 'Lihat data peserta',
            self::ParticipantsManage => 'Kelola peserta & langganan',
            self::TransactionsView => 'Lihat transaksi',
            self::TransactionsManage => 'Kelola transaksi & refund',
            self::RolesView => 'Lihat hak akses & peran',
            self::RolesManage => 'Kelola peran & izin',
            self::PassingGradesView => 'Lihat passing grade & kategori',
            self::PassingGradesManage => 'Kelola passing grade & kategori',
            self::AuditLogsView => 'Lihat log audit & anti-cheat',
            self::AuditLogsManage => 'Kelola pengaturan anti-cheat',
            self::FlyersView => 'Lihat flayer & promo',
            self::FlyersManage => 'Kelola flayer & promo',
        };
    }

    /**
     * Group every permission case by its module label.
     *
     * @return array<string, array<int, self>>
     */
    public static function grouped(): array
    {
        $groups = [];

        foreach (self::cases() as $permission) {
            $groups[$permission->module()][] = $permission;
        }

        return $groups;
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $permission): string => $permission->value, self::cases());
    }
}
