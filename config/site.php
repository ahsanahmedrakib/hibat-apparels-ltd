<?php

return [

    'name' => 'Hibat Apparels Ltd.',
    'short_name' => 'HAL',
    'tagline' => 'Work together, Win together...',
    'description' => 'Hibat Apparels Ltd. is a Bangladesh-based apparel manufacturer and exporter of functional outerwear, workwear, uniforms, denim, twill, knitwear, baby wear and kids wear for global brands.',
    'email' => 'info@hibatapparels.com',
    'phone' => '+880 1816 880452',
    'whatsapp' => '8801816880452',
    'hours' => 'Saturday - Thursday: 10AM - 7PM (UTC +06:00)',
    'timezone' => 'Asia/Dhaka',

    'socials' => [
        ['name' => 'Facebook', 'icon' => 'facebook', 'url' => '#'],
        ['name' => 'Instagram', 'icon' => 'instagram', 'url' => '#'],
        ['name' => 'LinkedIn', 'icon' => 'linkedin', 'url' => '#'],
    ],

    'hero_slides' => [
        [
            'eyebrow' => 'Best apparel solutions for',
            'title_lines' => [
                ['text' => "Women's", 'class' => 'block'],
            ],
            'image' => 'images/about/hero-1.jpg',
        ],
        [
            'eyebrow' => 'Quality manufacturing for',
            'title_lines' => [
                ['text' => "Men's", 'class' => 'block'],
            ],
            'image' => 'images/about/hero-2.jpg',
        ],
        [
            'eyebrow' => 'Premium outerwear collection',
            'title_lines' => [
                ['text' => 'Jackets', 'class' => 'block'],
            ],
            'image' => 'images/about/hero-3.jpg',
        ],
        [
            'eyebrow' => 'Thoughtful production for',
            'title_lines' => [
                ['text' => 'Kids', 'class' => 'block'],
            ],
            'image' => 'images/about/hero-4.png',
        ],
        [
            'eyebrow' => 'Consistent washes for',
            'title_lines' => [
                ['text' => 'Denim', 'class' => 'block'],
            ],
            'image' => 'images/about/hero-5.png',
        ],
        [
            'eyebrow' => 'Functional gear for',
            'title_lines' => [
                ['text' => 'Backpack', 'class' => 'block'],
            ],
            'image' => 'images/about/hero-6.png',
        ],
    ],

    'stats' => [
        ['value' => 12, 'suffix' => '', 'label' => 'Product categories'],
        ['value' => 3, 'suffix' => '', 'label' => 'Global offices'],
        ['value' => 6, 'suffix' => '', 'label' => 'Certifications'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Quality checked'],
    ],

    'products' => [
        [
            'slug' => 'functional-outerwear',
            'name' => 'Functional Outerwear',
            'icon' => 'outerwear',
            'image' => 'images/products/functional-outerwear.jpg',
            'summary' => 'Technical outerwear built for the field, the trail and the training ground - engineered for movement, weather and performance.',
            'children' => ['Hunting Dress', 'Active Wear', 'Sports Wear'],
            'highlights' => ['Weather-resistant fabrics', 'Ergonomic construction', 'Performance finishes'],
        ],
        [
            'slug' => 'workwear',
            'name' => 'Workwear',
            'icon' => 'workwear',
            'image' => 'images/products/workwear.jpg',
            'summary' => 'Hard-wearing workwear that keeps teams comfortable, visible and safe through long shifts and tough conditions.',
            'children' => [],
            'highlights' => ['Reinforced seams', 'Durable twill & canvas', 'Custom branding'],
        ],
        [
            'slug' => 'uniforms',
            'name' => 'Uniforms',
            'icon' => 'uniform',
            'image' => 'images/products/uniforms.jpg',
            'summary' => 'Precision-made defence and medical uniforms that balance discipline, comfort and everyday practicality.',
            'children' => ['Defence Uniforms', 'Medical Uniforms'],
            'highlights' => ['Spec-accurate detailing', 'Colour-fast fabrics', 'Bulk consistency'],
        ],
        [
            'slug' => 'jackets',
            'name' => 'Jackets',
            'icon' => 'jacket',
            'image' => 'images/products/jackets.jpg',
            'summary' => 'Layered protection for every season - from lightweight shells to insulated outdoor jackets.',
            'children' => [],
            'highlights' => ['Technical shells', 'Insulated options', 'Water-repellent finishes'],
        ],
        [
            'slug' => 'denim',
            'name' => 'Denim',
            'icon' => 'denim',
            'image' => 'images/products/denim.jpg',
            'summary' => 'Classic denim reimagined with modern fits, dependable washes and consistent quality at scale.',
            'children' => ['Long Pant', 'Shirts', 'Jackets', 'Denim Shorts'],
            'highlights' => ['Rigid & stretch denim', 'Consistent washes', 'Full size ranges'],
        ],
        [
            'slug' => 'twill',
            'name' => 'Twill',
            'icon' => 'twill',
            'image' => 'images/products/twill.jpg',
            'summary' => 'Versatile twill programmes covering chinos, cargos and joggers for work, outdoor and everyday wear.',
            'children' => ['Chino Long', 'Chino Shorts', 'Cargo', 'Joggers'],
            'highlights' => ['Cotton-rich twill', 'Garment dyeing', 'Comfort stretch'],
        ],
        [
            'slug' => 'knit-wear',
            'name' => 'Knit Wear',
            'icon' => 'knit',
            'image' => 'images/products/knitwear.jpg',
            'summary' => 'Soft, breathable knitwear for retail and promotional programmes - made to feel as good as it looks.',
            'children' => ['T-Shirt', 'Polo', 'Hoodie'],
            'highlights' => ['Single & double jersey', 'Fleece & terry', 'Custom prints & embroidery'],
        ],
        [
            'slug' => 'socks',
            'name' => 'Socks',
            'icon' => 'sock',
            'image' => 'images/products/socks.jpg',
            'summary' => 'Performance and everyday socks with reliable stretch, cushioning and colour retention.',
            'children' => [],
            'highlights' => ['Cushioned soles', 'Ribbed cuffs', 'Bulk packaging'],
        ],
        [
            'slug' => 'backpacks',
            'name' => 'Backpacks',
            'icon' => 'backpack',
            'image' => 'images/products/backpacks.jpg',
            'summary' => 'Functional backpacks for work, travel and outdoor use - designed around real-world carrying needs.',
            'children' => [],
            'highlights' => ['Durable textiles', 'Ergonomic straps', 'Utility compartments'],
        ],
        [
            'slug' => 'accessories',
            'name' => 'Accessories',
            'icon' => 'accessories',
            'image' => 'images/products/accessories.jpg',
            'summary' => 'The finishing touches that complete a collection - caps, belts, gloves and more.',
            'children' => [],
            'highlights' => ['Headwear & caps', 'Belts & gloves', 'Private-label ready'],
        ],
        [
            'slug' => 'baby',
            'name' => 'Baby',
            'icon' => 'knit',
            'image' => 'images/products/baby.jfif',
            'summary' => 'Comfortable baby clothing made with soft fabrics and thoughtful everyday details.',
            'children' => [],
            'highlights' => ['Soft fabrics', 'Comfortable fits', 'Careful finishing'],
        ],
        [
            'slug' => 'kids-wear',
            'name' => 'Kids Wear',
            'icon' => 'jacket',
            'image' => 'images/products/kids.webp',
            'summary' => 'Versatile kids clothing designed for comfort, movement and everyday wear.',
            'children' => [],
            'highlights' => ['Comfortable fits', 'Durable fabrics', 'Everyday styles'],
        ],
    ],

    'locations' => [
        [
            'slug' => 'corporate-office',
            'label' => 'Corporate Office',
            'city' => 'Dhaka',
            'country' => 'Bangladesh',
            'address' => 'House #08, Road #04/A, Sector #15/G, Uttara, Dhaka',
            'roles' => ['Head Office', 'Merchandising', 'Design & Development', 'Sourcing'],
            'map' => 'House 08, Road 04/A, Sector 15/G, Uttara, Dhaka, Bangladesh',
            'embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4365.62928812658!2d90.39593927593027!3d23.87837268385048!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c5000d6da539%3A0xfe8fdbbd1c8439bc!2sHibat%20Apparels%20Ltd.!5e1!3m2!1sen!2sbd!4v1796381592604!5m2!1sen!2sbd',
            'icon' => 'office',
            'note' => 'Our commercial and product development hub, close to Dhaka airport and the countrys leading fabric and trim markets.',
        ],
        [
            'slug' => 'factory',
            'label' => 'Factory',
            'city' => 'Tongi, Gazipur',
            'country' => 'Bangladesh',
            'address' => 'Leadtime Apparels Ltd, Gazipura 27, Tongi, Gazipur',
            'roles' => ['Production', 'Quality Control', 'Sample Room', 'Finishing & Packing'],
            'map' => 'Leadtime Apparels Ltd, Gazipura 27, Tongi, Gazipur, Bangladesh',
            'embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4364.2528758848175!2d90.37686819999999!3d23.9191462!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c51fabc1004f%3A0x9bccd8abdfc0e005!2sLeadtime%20Apparels%20Ltd!5e1!3m2!1sen!2sbd!4v1796381703557!5m2!1sen!2sbd',
            'icon' => 'factory',
            'note' => 'Our owned production floor, where cutting, sewing, finishing and final inspection happen under one roof.',
        ],
        [
            'slug' => 'usa-office',
            'label' => 'USA Office',
            'city' => 'San Jose',
            'country' => 'California, USA',
            'address' => '1656 Camarena Pl, San Jose, CA 95121, California, USA',
            'roles' => ['Business Development', 'Client Support', 'Logistics Coordination'],
            'map' => '1656 Camarena Pl, San Jose, CA 95121, California, USA',
            'icon' => 'globe',
            'note' => 'Our North America touchpoint for sales, client service and shipment coordination across US time zones.',
        ],
        [
            'slug' => 'pakistan-office',
            'label' => 'Pakistan Office',
            'city' => 'Karachi',
            'country' => 'Pakistan',
            'address' => 'R-39, Sector 14-B, Shadman Town, North Nazimabad Town, Karachi, Pakistan',
            'roles' => ['Sourcing', 'Business Development', 'Client Support'],
            'map' => 'R-39, Sector 14-B, Shadman Town, North Nazimabad Town, Karachi, Pakistan',
            'icon' => 'office',
            'note' => 'Our Pakistan liaison office supporting sourcing, client coordination and regional partnerships.',
        ],
    ],

    'certifications' => [
        ['name' => 'RSC', 'short' => 'RSC', 'image' => 'images/certificates/rsc.png'],
        ['name' => 'OEKO-TEX Standard 100', 'short' => 'OEKO-TEX', 'image' => 'images/certificates/oeko.png'],
        ['name' => 'amfori BSCI', 'short' => 'BSCI', 'image' => 'images/certificates/amfori.png'],
        ['name' => 'GOTS', 'short' => 'GOTS', 'image' => 'images/certificates/gots.png'],
        ['name' => 'SEDEX', 'short' => 'SEDEX', 'image' => 'images/certificates/sedex.png'],
        ['name' => 'ISO 9001:2015', 'short' => 'ISO', 'image' => 'images/certificates/iso.png'],
        ['name' => 'BGBA', 'short' => 'BGBA', 'image' => 'images/certificates/bgba.png'],
    ],

    'clients' => [
        'Konges Slojd',
        'Texmania',
        'Al Fan Emirates',
        'Montefuego',
        "Rattan's Freezone",
    ],

    'destinations' => [
        ['name' => 'Denmark', 'image' => 'images/destinations/denmark.jfif'],
        ['name' => 'Spain', 'image' => 'images/destinations/spain.jpg'],
        ['name' => 'Middle East', 'image' => 'images/destinations/middle-east.jpg'],
        ['name' => 'Latin America', 'image' => 'images/destinations/latin-america.jfif'],
    ],

    'services' => [
        'Innovation and international know-how',
        'Customer support and expert advice on material selection',
        'Customised solutions and ongoing production monitoring',
        'Competent project management from acquisition to final delivery',
        'Immediate availability of a wide product range',
        'Global and reliable logistics',
        'Import handling and documentation',
        'Warehousing and centralised or decentralised delivery',
        'Excellent quality-price-performance ratio with in-house production',
    ],

    'service_groups' => [
        [
            'slug' => 'fresh-order',
            'label' => 'Fresh Order',
            'description' => 'Design development, sourcing, sampling, production, quality control and shipping - managed end to end.',
            'items' => [
                ['name' => 'Design Development', 'image' => 'images/about/quality.jpg'],
                ['name' => 'Research and Development', 'image' => 'images/about/company.jpg'],
                ['name' => 'Production Sampling', 'image' => 'images/about/factory.jpg'],
                ['name' => 'Material Sourcing', 'image' => 'images/products/twill.jpg'],
                ['name' => 'Cost and Price Negotiation', 'image' => 'images/about/team.jpg'],
                ['name' => 'Business Monitoring', 'image' => 'images/about/hero-2.jpg'],
                ['name' => 'QA and Technical Support', 'image' => 'images/about/hero-1.jpg'],
                ['name' => 'Shipping & Logistics', 'image' => 'images/about/hero-3.jpg'],
                ['name' => 'On-Time Shipment', 'image' => 'images/products/backpacks.jpg'],
                ['name' => 'Compliance and Factory Health Check', 'image' => 'images/about/sustainability.jpg'],
            ],
        ],
        [
            'slug' => 'surplus-stocklot-exporter',
            'label' => 'Surplus/Stocklot Exporter',
            'description' => 'Original products, best quality and best price from surplus and stocklot lines.',
            'items' => [
                ['name' => 'Original Products', 'image' => 'images/products/knitwear.jpg'],
                ['name' => 'Best Quality', 'image' => 'images/products/functional-outerwear.jpg'],
                ['name' => 'Best Price', 'image' => 'images/products/denim.jpg'],
            ],
        ],
    ],

    'process' => [
        [
            'title' => 'Brief & consultation',
            'description' => 'Share your concept, quantities and target price. We advise on fabrics, fits and feasibility.',
        ],
        [
            'title' => 'Design & sampling',
            'description' => 'Our team develops tech packs and delivers samples quickly for your approval.',
        ],
        [
            'title' => 'Sourcing & production',
            'description' => 'Approved materials move into our factory with clear timelines and live updates.',
        ],
        [
            'title' => 'Quality control',
            'description' => 'Inline and final inspections keep every order consistent with your standards.',
        ],
        [
            'title' => 'Logistics & delivery',
            'description' => 'We handle packing, documentation and shipping to your door, worldwide.',
        ],
    ],

    'why_us' => [
        [
            'icon' => 'factory',
            'title' => 'In-house factory',
            'description' => 'Our own production floor in Tongi, Gazipur gives you direct control over quality and lead times.',
        ],
        [
            'icon' => 'shield',
            'title' => 'Compliance-first',
            'description' => 'Certified partners and audited processes protect your brand at every stage.',
        ],
        [
            'icon' => 'layers',
            'title' => 'End-to-end service',
            'description' => 'Development, sampling, production, QC and logistics - handled under one roof.',
        ],
        [
            'icon' => 'globe',
            'title' => 'Global offices',
            'description' => 'Teams in Dhaka and San Jose keep you close to production and close to your market.',
        ],
        [
            'icon' => 'package',
            'title' => 'Flexible MOQs',
            'description' => 'Programmes sized for growing labels and established brands alike.',
        ],
        [
            'icon' => 'truck',
            'title' => 'On-time delivery',
            'description' => 'Realistic planning and transparent communication from sampling to shipment.',
        ],
    ],

    'values' => [
        [
            'icon' => 'target',
            'title' => 'Our mission',
            'description' => 'To make world-class apparel manufacturing simple, transparent and dependable for brands of every size.',
        ],
        [
            'icon' => 'globe',
            'title' => 'Our vision',
            'description' => 'To be the partner of choice for functional, work and lifestyle apparel made responsibly in Bangladesh.',
        ],
        [
            'icon' => 'handshake',
            'title' => 'Our promise',
            'description' => 'Work together, win together - honest communication, consistent quality and long-term relationships.',
        ],
    ],

    'contact_subjects' => [
        'General enquiry',
        'Request a quote',
        'Product development',
        'Partnership',
        'Career',
    ],

];
