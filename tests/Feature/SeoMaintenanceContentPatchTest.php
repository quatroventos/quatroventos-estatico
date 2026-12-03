<?php

namespace Tests\Feature;

use App\Cms\SeoMaintenanceContentPatch;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMaintenanceContentPatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_patch_updates_links_faq_hours_and_support_price_only(): void
    {
        $support = Page::query()->create([
            'slug' => 'suporte-e-infraestrutura',
            'locale' => 'pt-BR',
            'template' => 'custom',
            'status' => 'published',
            'published_at' => now(),
            'seo_title' => 'Suporte',
            'content' => [
                'sections' => [
                    [
                        'type' => 'site.cards',
                        'data' => [
                            'items' => [
                                [
                                    'title' => 'Manutenção de sites',
                                    'body' => '<p>Planos a partir de R$ 350/mês.</p>',
                                    'href' => '/manutencao-de-sites',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $web = Page::query()->create([
            'slug' => 'desenvolvimento-web',
            'locale' => 'pt-BR',
            'template' => 'custom',
            'status' => 'published',
            'published_at' => now(),
            'seo_title' => 'Web',
            'content' => [
                'sections' => [
                    [
                        'type' => 'site.faq',
                        'data' => [
                            'items' => [
                                [
                                    'question' => 'E após a publicação?',
                                    'answer' => '<p>planos de manutenção para sites e WordPress em <a href="/manutencao-de-sites">Manutenção</a>.</p>',
                                ],
                                [
                                    'question' => 'Quanto custa um site?',
                                    'answer' => '<p>Landing pages a partir de R$ 350,00.</p>',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $maintenance = Page::query()->create([
            'slug' => 'manutencao-de-sites-wordpress',
            'locale' => 'pt-BR',
            'template' => 'custom',
            'status' => 'published',
            'published_at' => now(),
            'seo_title' => 'Manutenção de sites Wordpress a R$ 290,00 | Quatro Ventos',
            'content' => [
                'sections' => [
                    [
                        'type' => 'site.faq',
                        'data' => [
                            'items' => [
                                [
                                    'question' => 'Qual a diferença entre os planos?',
                                    'answer' => '<p>Todos têm helpdesk por WhatsApp, portal do cliente e e-mail. O <strong>Basic</strong> tem backups semanais, checagem de disponibilidade diária, inspeção visual mensal e 1h técnica para ajustes por mês. O <strong>Standard</strong> passa a checagem para horária, a inspeção para semanal, as horas para <strong>3h</strong> e inclui monitoramento de segurança. O <strong>Pro</strong> tem <strong>atendimento prioritário</strong>, backups diários, inspeção visual duas vezes por semana, <strong>6h</strong> técnicas por mês e testes de checkout semanais.</p>',
                                ],
                                [
                                    'question' => 'O que são as horas técnicas?',
                                    'answer' => '<p>São horas reservadas para pedir ajustes, correções ou melhorias no site. O Basic inclui 1h por mês, o Standard 3h e o Pro 6h.</p>',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $enSupport = Page::query()->create([
            'slug' => 'support-infrastructure-services',
            'locale' => 'en',
            'template' => 'custom',
            'status' => 'published',
            'published_at' => now(),
            'seo_title' => 'Support',
            'content' => [
                'sections' => [
                    [
                        'type' => 'site.cards',
                        'data' => [
                            'items' => [
                                [
                                    'title' => 'Website maintenance',
                                    'body' => '<p>Plans starting at R$ 350/month.</p>',
                                    'href' => '/manutencao-de-sites',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $this->assertSame(4, SeoMaintenanceContentPatch::apply());

        $support->refresh();
        $web->refresh();
        $maintenance->refresh();
        $enSupport->refresh();

        $this->assertSame('/manutencao-de-sites-wordpress', $support->content['sections'][0]['data']['items'][0]['href']);
        $this->assertSame('<p>Planos a partir de R$ 290/mês.</p>', $support->content['sections'][0]['data']['items'][0]['body']);

        $this->assertStringContainsString('href="/manutencao-de-sites-wordpress"', $web->content['sections'][0]['data']['items'][0]['answer']);
        $this->assertStringContainsString('Landing pages a partir de R$ 350,00', $web->content['sections'][0]['data']['items'][1]['answer']);

        $this->assertStringContainsString('2h técnicas para ajustes por mês', $maintenance->content['sections'][0]['data']['items'][0]['answer']);
        $this->assertStringContainsString('as horas para <strong>4h</strong>', $maintenance->content['sections'][0]['data']['items'][0]['answer']);
        $this->assertStringContainsString('<strong>8h</strong> técnicas por mês', $maintenance->content['sections'][0]['data']['items'][0]['answer']);
        $this->assertStringNotContainsString('1h técnica para ajustes', $maintenance->content['sections'][0]['data']['items'][0]['answer']);
        $this->assertStringContainsString('Basic inclui 2h por mês, o Standard 4h e o Pro 8h', $maintenance->content['sections'][0]['data']['items'][1]['answer']);
        $this->assertSame('Manutenção de sites Wordpress a R$ 290,00 | Quatro Ventos', $maintenance->seo_title);

        $this->assertSame('/en/wordpress-site-maintenance', $enSupport->content['sections'][0]['data']['items'][0]['href']);
        $this->assertSame('<p>Plans starting at R$ 290/month.</p>', $enSupport->content['sections'][0]['data']['items'][0]['body']);
    }
}
