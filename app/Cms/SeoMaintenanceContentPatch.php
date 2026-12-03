<?php

namespace App\Cms;

use App\Models\Page;

class SeoMaintenanceContentPatch
{
    /**
     * Destino da URL antiga de manutenção, por locale da página.
     *
     * @var array<string, string>
     */
    public const MAINTENANCE_HREF = [
        'pt-BR' => '/manutencao-de-sites-wordpress',
        'en' => '/en/wordpress-site-maintenance',
        'es' => '/es/mantenimiento-wordpress',
    ];

    /**
     * @var array<string, list<string>>
     */
    public const MAINTENANCE_SLUGS = [
        'pt-BR' => ['manutencao-de-sites-wordpress', 'manutencao-de-sites'],
        'en' => ['wordpress-site-maintenance'],
        'es' => ['mantenimiento-wordpress'],
    ];

    /**
     * @var array<string, string>
     */
    public const SUPPORT_SLUGS = [
        'pt-BR' => 'suporte-e-infraestrutura',
        'en' => 'support-infrastructure-services',
        'es' => 'soporte-infraestructura-sistemas',
    ];

    /**
     * Substituições exatas do FAQ (HTML e JSON-LD saem do mesmo content).
     *
     * @var array<string, list<array{0: string, 1: string}>>
     */
    public const FAQ_REPLACEMENTS = [
        'pt-BR' => [
            [
                'Todos têm helpdesk por WhatsApp, portal do cliente e e-mail. O Basic tem backups semanais, checagem de disponibilidade diária, inspeção visual mensal e 1h técnica para ajustes por mês. O Standard passa a checagem para horária, a inspeção para semanal, as horas para 3h e inclui monitoramento de segurança. O Pro tem atendimento prioritário, backups diários, inspeção visual duas vezes por semana, 6h técnicas por mês e testes de checkout semanais.',
                'Todos têm helpdesk por WhatsApp, portal do cliente e e-mail. O Basic tem backups semanais, checagem de disponibilidade diária, inspeção visual mensal e 2h técnicas para ajustes por mês. O Standard passa a checagem para horária, a inspeção para semanal, as horas para 4h e inclui monitoramento de segurança. O Pro tem atendimento prioritário, backups diários, inspeção visual duas vezes por semana, 8h técnicas por mês e testes de checkout semanais.',
            ],
            [
                'Todos têm helpdesk por WhatsApp, portal do cliente e e-mail. O <strong>Basic</strong> tem backups semanais, checagem de disponibilidade diária, inspeção visual mensal e 1h técnica para ajustes por mês. O <strong>Standard</strong> passa a checagem para horária, a inspeção para semanal, as horas para <strong>3h</strong> e inclui monitoramento de segurança. O <strong>Pro</strong> tem <strong>atendimento prioritário</strong>, backups diários, inspeção visual duas vezes por semana, <strong>6h</strong> técnicas por mês e testes de checkout semanais.',
                'Todos têm helpdesk por WhatsApp, portal do cliente e e-mail. O <strong>Basic</strong> tem backups semanais, checagem de disponibilidade diária, inspeção visual mensal e 2h técnicas para ajustes por mês. O <strong>Standard</strong> passa a checagem para horária, a inspeção para semanal, as horas para <strong>4h</strong> e inclui monitoramento de segurança. O <strong>Pro</strong> tem <strong>atendimento prioritário</strong>, backups diários, inspeção visual duas vezes por semana, <strong>8h</strong> técnicas por mês e testes de checkout semanais.',
            ],
            [
                'São horas reservadas para pedir ajustes, correções ou melhorias no site. O Basic inclui 1h por mês, o Standard 3h e o Pro 6h.',
                'São horas reservadas para pedir ajustes, correções ou melhorias no site. O Basic inclui 2h por mês, o Standard 4h e o Pro 8h.',
            ],
        ],
        'en' => [
            [
                'All plans include helpdesk via WhatsApp, client portal, and email. Basic offers weekly backups, daily uptime checks, monthly visual inspection, and 1 technical hour for adjustments per month. Standard upgrades to hourly checks, weekly inspection, 3 hours, and adds security monitoring. Pro includes priority support, daily backups, visual inspection twice a week, 6 technical hours per month, and weekly checkout testing.',
                'All plans include helpdesk via WhatsApp, client portal, and email. Basic offers weekly backups, daily uptime checks, monthly visual inspection, and 2 technical hours for adjustments per month. Standard upgrades to hourly checks, weekly inspection, 4 hours, and adds security monitoring. Pro includes priority support, daily backups, visual inspection twice a week, 8 technical hours per month, and weekly checkout testing.',
            ],
            [
                'All plans include helpdesk via WhatsApp, client portal, and email. <strong>Basic</strong> offers weekly backups, daily uptime checks, monthly visual inspection, and 1 technical hour for adjustments per month. <strong>Standard</strong> upgrades to hourly checks, weekly inspection, 3 hours, and adds security monitoring. <strong>Pro</strong> includes <strong>priority support</strong>, daily backups, visual inspection twice a week, <strong>6</strong> technical hours per month, and weekly checkout testing.',
                'All plans include helpdesk via WhatsApp, client portal, and email. <strong>Basic</strong> offers weekly backups, daily uptime checks, monthly visual inspection, and 2 technical hours for adjustments per month. <strong>Standard</strong> upgrades to hourly checks, weekly inspection, 4 hours, and adds security monitoring. <strong>Pro</strong> includes <strong>priority support</strong>, daily backups, visual inspection twice a week, <strong>8</strong> technical hours per month, and weekly checkout testing.',
            ],
            [
                'These are hours set aside for you to request changes, fixes, or improvements to your site. Basic includes 1 hour per month, Standard 3 hours, and Pro 6 hours.',
                'These are hours set aside for you to request changes, fixes, or improvements to your site. Basic includes 2 hours per month, Standard 4 hours, and Pro 8 hours.',
            ],
        ],
        'es' => [
            [
                'Todos cuentan con helpdesk por WhatsApp, portal del cliente y correo electrónico. El Basic incluye backups semanales, chequeo de disponibilidad diario, inspección visual mensual y 1h técnica para ajustes al mes. El Standard pasa el chequeo a cada hora, la inspección a semanal, las horas a 3h y suma monitoreo de seguridad. El Pro ofrece atención prioritaria, backups diarios, inspección visual dos veces por semana, 6h técnicas al mes y pruebas de checkout semanales.',
                'Todos cuentan con helpdesk por WhatsApp, portal del cliente y correo electrónico. El Basic incluye backups semanales, chequeo de disponibilidad diario, inspección visual mensual y 2h técnicas para ajustes al mes. El Standard pasa el chequeo a cada hora, la inspección a semanal, las horas a 4h y suma monitoreo de seguridad. El Pro ofrece atención prioritaria, backups diarios, inspección visual dos veces por semana, 8h técnicas al mes y pruebas de checkout semanales.',
            ],
            [
                'Todos cuentan con helpdesk por WhatsApp, portal del cliente y correo electrónico. El <strong>Basic</strong> incluye backups semanales, chequeo de disponibilidad diario, inspección visual mensual y 1h técnica para ajustes al mes. El <strong>Standard</strong> pasa el chequeo a cada hora, la inspección a semanal, las horas a <strong>3h</strong> y suma monitoreo de seguridad. El <strong>Pro</strong> ofrece <strong>atención prioritaria</strong>, backups diarios, inspección visual dos veces por semana, <strong>6h</strong> técnicas al mes y pruebas de checkout semanales.',
                'Todos cuentan con helpdesk por WhatsApp, portal del cliente y correo electrónico. El <strong>Basic</strong> incluye backups semanales, chequeo de disponibilidad diario, inspección visual mensual y 2h técnicas para ajustes al mes. El <strong>Standard</strong> pasa el chequeo a cada hora, la inspección a semanal, las horas a <strong>4h</strong> y suma monitoreo de seguridad. El <strong>Pro</strong> ofrece <strong>atención prioritaria</strong>, backups diarios, inspección visual dos veces por semana, <strong>8h</strong> técnicas al mes y pruebas de checkout semanales.',
            ],
            [
                'Son horas reservadas para pedir ajustes, correcciones o mejoras en el sitio. Basic incluye 1h al mes, Standard 3h y Pro 6h.',
                'Son horas reservadas para pedir ajustes, correcciones o mejoras en el sitio. Basic incluye 2h al mes, Standard 4h y Pro 8h.',
            ],
        ],
    ];

    /**
     * @var array<string, array{0: string, 1: string}>
     */
    public const SUPPORT_PRICE = [
        'pt-BR' => ['Planos a partir de R$ 350/mês.', 'Planos a partir de R$ 290/mês.'],
        'en' => ['Plans starting at R$ 350/month.', 'Plans starting at R$ 290/month.'],
        'es' => ['Planes desde R$ 350/mes.', 'Planes desde R$ 290/mes.'],
    ];

    public static function apply(): int
    {
        $updated = 0;

        Page::query()->orderBy('id')->each(function (Page $page) use (&$updated): void {
            if (self::applyToPage($page)) {
                $updated++;
            }
        });

        return $updated;
    }

    public static function applyToPage(Page $page): bool
    {
        $locale = $page->localeCode();
        $content = $page->content;
        if (! is_array($content)) {
            return false;
        }

        $encoded = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (! is_string($encoded)) {
            return false;
        }

        $next = self::replaceMaintenanceHrefs($encoded, $locale);

        if (self::isMaintenancePage($page, $locale)) {
            foreach (self::FAQ_REPLACEMENTS[$locale] ?? [] as [$from, $to]) {
                $next = str_replace($from, $to, $next);
            }
        }

        if (self::isSupportPage($page, $locale)) {
            [$from, $to] = self::SUPPORT_PRICE[$locale] ?? [null, null];
            if (is_string($from) && is_string($to)) {
                $next = str_replace($from, $to, $next);
            }
        }

        if ($next === $encoded) {
            return false;
        }

        $decoded = json_decode($next, true);
        if (! is_array($decoded)) {
            return false;
        }

        $page->content = $decoded;
        $page->save();

        return true;
    }

    private static function isMaintenancePage(Page $page, string $locale): bool
    {
        return in_array($page->slug, self::MAINTENANCE_SLUGS[$locale] ?? [], true);
    }

    private static function isSupportPage(Page $page, string $locale): bool
    {
        return $page->slug === (self::SUPPORT_SLUGS[$locale] ?? null);
    }

    private static function replaceMaintenanceHrefs(string $json, string $locale): string
    {
        $target = self::MAINTENANCE_HREF[$locale] ?? self::MAINTENANCE_HREF['pt-BR'];

        return (string) preg_replace_callback(
            '#(?:https?://(?:www\.)?quatroventos\.com\.br)?/manutencao-de-sites(?!-wordpress)(/)?#',
            function (array $match) use ($target): string {
                $trailing = ($match[1] ?? '') === '/' && ! str_ends_with($target, '/') ? '/' : '';

                return $target.$trailing;
            },
            $json
        );
    }
}
