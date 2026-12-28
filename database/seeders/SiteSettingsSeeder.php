<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'brand' => [
                'name' => 'Gyanman Interiors',
                'tagline' => 'Key to your Heaven Place',
                'copyright' => '© 2026 Gyanman Interiors. All rights reserved.',
                'instagram_url' => 'https://www.instagram.com/gyanman_interiors/',
                'instagram_handle' => '@gyanman_interiors',
            ],
            'colors' => [
                'palette' => SettingsService::DEFAULT_COLORS,
            ],
            'typography' => [
                'fonts' => SettingsService::DEFAULT_FONT,
            ],
            'whatsapp' => [
                'number' => '919670309308',
                'display_number' => '+91 96703 09308',
                'floating_enabled' => '1',
                'floating_position' => 'bottom-right',
                'floating_label' => 'WhatsApp',
                'pulse_animation' => '1',
                'default_template' => 'Hi Gyanman Interiors, I would like to book a consultation.',
                'service_template' => 'Hi Gyanman Interiors, I am interested in your {service_name} service. Please share details and pricing.',
                'project_template' => 'Hi Gyanman Interiors, I love the {project_title} project in {project_city}. I would like a similar design for my space.',
                'package_template' => 'Hi Gyanman Interiors, I would like to request a quote for the {package_name} interior design package.',
                'consultation_template' => "Hello {brand},\nI would like to book a free interior design consultation.\n\n*Name:* {name}\n*Phone:* {phone}\n*City:* {city}\n*Property Type:* {property_type}\n*Approx. Budget:* {budget}\n*Preferred Timeline:* {timeline}\n{notes}\n\nSource: {source_page}",
            ],
            'footer' => [
                'bio' => 'Key to your Heaven Place. We design residential, commercial, and turnkey interiors with 3D visualization, modular execution, and a 45-day delivery promise.',
                'show_back_to_top' => '1',
                'credit_line' => '',
            ],
            'seo_defaults' => [
                'title_suffix' => ' | Gyanman Interiors',
                'og_image' => 'https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1200&q=85&auto=format&fit=crop',
            ],
            'about' => [
                'content' => '<section class="page-header">
    <div class="tint tint-1"></div><div class="fade"></div>
    <div class="container page-header-content">
        <h1 class="reveal">Designing Visions. Crafting Perfection.</h1>
        <p class="reveal">Where creativity meets innovation and craftsmanship meets precision.</p>
        <a href="https://wa.me/919670309308?text=Hi%20Gyanman%20Interiors,%20I%20read%20your%20About%20page%20and%20would%20like%20to%20book%20a%20free%20design%20consultation." class="btn btn-wa reveal" target="_blank" rel="noopener noreferrer">
            Explore Our Services
        </a>
        <a href="https://wa.me/919670309308?text=Hi%20Gyanman%20Interiors,%20I%20would%20like%20to%20discuss%20my%20project." class="btn btn-cta reveal" target="_blank" rel="noopener noreferrer">
            Discuss Your Project
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Introduction</span></div>
            <h2 class="section-title reveal">Who We Are</h2>
            <p class="section-subhead reveal">Beyond Design. Beyond Imagination.</p>
        </div>
        <div style="font-size:1.05rem;color:var(--color-ink-secondary);line-height:1.8;max-width:46rem;margin:0 auto;">
            <p><strong>At Gyanman Interiors, we believe every space begins with an idea and every great idea deserves exceptional execution.</strong></p>
            <p>Established in 2022, we bring together interior design, advanced 3D visualisation, architectural detailing and customised fabrication under one roof.</p>
            <p>Our expertise combines creative thinking with technical precision, offering solutions that go beyond conventional interior design.</p>
            <p>From conceptual drawings to realistic visualisations and intricate material carving, we focus on creating designs that reflect individuality, functionality and timeless aesthetics.</p>
        </div>
        <div style="text-align:center;margin-top:2.5rem">
            <a href="https://wa.me/919670309308?text=Hi%20Gyanman%20Interiors,%20I%20want%20to%20discover%20the%20Gyanman%20Approach." class="btn btn-cta" target="_blank" rel="noopener noreferrer">
                Discover the Gyanman Approach &rarr;
            </a>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Our Expertise</span></div>
            <h2 class="section-title reveal">Our Core Services</h2>
            <p class="section-subhead reveal">Comprehensive design and fabrication solutions for every dimension of architecture.</p>
        </div>
        <div class="services-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-top:1.5rem">
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">2D Design &amp; Planning</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Detailed layouts, space planning and technical drawings.</p>
            </div>
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">3D Visualisation</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Realistic renders, 360&deg; views and immersive walkthroughs.</p>
            </div>
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">Metal Fabrication</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Custom metal jalis, partitions, gates, facades and architectural elements.</p>
            </div>
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">Stone Carving</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Custom patterns, reliefs and precision architectural carving.</p>
            </div>
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">MDF &amp; HDHMR Carving</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Decorative panels, CNC patterns and customised surface detailing.</p>
            </div>
            <div class="service-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;color:var(--color-ink)">Composite Carving</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Custom composite designs, panels and architectural detailing.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">What Sets Us Apart</span></div>
            <h2 class="section-title reveal">Why Gyanman Interiors?</h2>
            <p class="section-subhead reveal">We combine design intelligence with material expertise to deliver solutions that are creative, practical and detail-oriented.</p>
        </div>
        <div class="features-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-top:1.5rem">
            <div class="feature-item reveal">
                <strong style="color:var(--color-primary)">Design-Driven Thinking:</strong>
                <span style="color:var(--color-ink-secondary);font-size:0.9rem">Every project begins with understanding the vision and purpose.</span>
            </div>
            <div class="feature-item reveal">
                <strong style="color:var(--color-primary)">Visual Clarity:</strong>
                <span style="color:var(--color-ink-secondary);font-size:0.9rem">Experience your design through realistic 3D renders before execution.</span>
            </div>
            <div class="feature-item reveal">
                <strong style="color:var(--color-primary)">Material Versatility:</strong>
                <span style="color:var(--color-ink-secondary);font-size:0.9rem">Expertise across stone, MDF, HDHMR, composite and metal.</span>
            </div>
            <div class="feature-item reveal">
                <strong style="color:var(--color-primary)">Customised Craftsmanship:</strong>
                <span style="color:var(--color-ink-secondary);font-size:0.9rem">Specialised designs developed around project requirements.</span>
            </div>
            <div class="feature-item reveal">
                <strong style="color:var(--color-primary)">Integrated Solutions:</strong>
                <span style="color:var(--color-ink-secondary);font-size:0.9rem">Design, visualisation and fabrication services in one place.</span>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Process</span></div>
            <h2 class="section-title reveal">Our Design-to-Execution Process</h2>
            <p class="section-subhead reveal">From Concept to Creation</p>
        </div>
        <div class="process-steps" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-top:1.5rem">
            <div class="step reveal">
                <div class="step-num" style="background:var(--color-primary);color:#fff;width:2.2rem;height:2.2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:0.75rem">01</div>
                <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:0.4rem">Discover</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.5">Understanding your vision, requirements, space and project objectives.</p>
            </div>
            <div class="step reveal">
                <div class="step-num" style="background:var(--color-primary);color:#fff;width:2.2rem;height:2.2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:0.75rem">02</div>
                <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:0.4rem">Design</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.5">Developing 2D layouts, technical drawings and creative concepts.</p>
            </div>
            <div class="step reveal">
                <div class="step-num" style="background:var(--color-primary);color:#fff;width:2.2rem;height:2.2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:0.75rem">03</div>
                <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:0.4rem">Visualise</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.5">Creating realistic 3D renders, 360&deg; views and walkthroughs.</p>
            </div>
            <div class="step reveal">
                <div class="step-num" style="background:var(--color-primary);color:#fff;width:2.2rem;height:2.2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:0.75rem">04</div>
                <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:0.4rem">Fabricate</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.5">Developing customised metal, stone, MDF, HDHMR and composite elements.</p>
            </div>
            <div class="step reveal">
                <div class="step-num" style="background:var(--color-primary);color:#fff;width:2.2rem;height:2.2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;margin-bottom:0.75rem">05</div>
                <h4 style="font-size:0.95rem;font-weight:700;margin-bottom:0.4rem">Execute</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.5">Bringing the approved design into reality through detailed execution.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Spaces We Transform</span></div>
            <h2 class="section-title reveal">Our Project Categories</h2>
            <p class="section-subhead reveal">Ideas Brought to Life.</p>
        </div>
        <div class="category-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-top:1.5rem">
            <div class="category-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.4rem;color:var(--color-ink)">Residential Interiors</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Homes, apartments, bungalows and villas.</p>
            </div>
            <div class="category-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.4rem;color:var(--color-ink)">Commercial Interiors</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Offices, workspaces and business environments.</p>
            </div>
            <div class="category-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.4rem;color:var(--color-ink)">Hospitality Spaces</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Restaurants, bars, cafes and lounges.</p>
            </div>
            <div class="category-card reveal" style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem">
                <h4 style="font-size:1rem;font-weight:700;margin-bottom:0.4rem;color:var(--color-ink)">Architectural Elements</h4>
                <p style="font-size:0.85rem;color:var(--color-ink-secondary);line-height:1.6">Facades, partitions, screens and decorative elements.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal" style="color:var(--color-terracotta)"><span class="line"></span><span class="text">Portfolio</span></div>
            <h2 class="section-title reveal" style="font-size:2rem;margin-bottom:1rem">Our Work</h2>
            <p class="section-subhead reveal" style="color:rgba(255,255,255,0.8)">Explore our design concepts, architectural visualisations, customised fabrication and creative detailing.</p>
        </div>
        <ul style="list-style:none;padding:0;margin:1.5rem 0;max-width:40rem">
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Residential 3D renders</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Commercial interior concepts</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Bar and restaurant designs</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Exterior and bungalow designs</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Stone and MDF carving</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> HDHMR and composite work</li>
            <li style="margin-bottom:0.6rem;color:#fff"><span style="color:var(--color-mustard);font-weight:700">&#9733;</span> Metal fabrication projects</li>
        </ul>
        <div style="text-align:center;margin-top:2rem">
            <a href="/projects" class="btn btn-cta" style="background:var(--color-mustard);color:#111827">Explore Our Portfolio</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" style="text-align:center">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Get in Touch</span></div>
            <h2 class="section-title reveal">Have a Vision? Let\'s Design It.</h2>
            <p class="section-subhead reveal">Every remarkable space begins with a conversation. Whether you are planning a new interior, developing an architectural concept or looking for customised fabrication, we are ready to collaborate.</p>
        </div>
        <div style="text-align:center;margin-top:2rem">
            <p style="font-size:1.1rem;color:var(--color-ink-secondary);margin-bottom:0.5rem"><strong>GYANMAN INTERIORS</strong></p>
            <p style="font-size:0.95rem;color:var(--color-ink-secondary);margin-bottom:0.25rem">&#9742; +91 9670309308</p>
            <p style="font-size:0.95rem;color:var(--color-ink-secondary);margin-bottom:1.5rem">&#9993; gyanmaninnovations@gmail.com</p>
            <a href="https://wa.me/919670309308?text=Hi%20Gyanman%20Interiors,%20I%20have%20a%20vision%20and%20would%20like%20to%20start%20my%20project." class="btn btn-cta btn-lg" target="_blank" rel="noopener noreferrer">
                Get in Touch | Start Your Project
            </a>
        </div>
    </div>
</section>'
            ],
        ];

        foreach ($settings as $group => $pairs) {
            foreach ($pairs as $key => $value) {
                SiteSetting::updateOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['value' => is_array($value) ? json_encode($value) : $value]
                );
            }
        }

        SiteSetting::flushCache();
    }
}
