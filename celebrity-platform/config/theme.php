<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Layout System
    |--------------------------------------------------------------------------
    | Defines global spacing rhythm & section structure
    */
    'layout' => [
        'container'        => 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8',
        'section_gap'      => 'space-y-36',
        'section_padding'  => 'py-28 md:py-32',
        'hero_padding'     => 'pt-36 md:pt-40 pb-32 md:pb-36',
    ],

    /*
    |--------------------------------------------------------------------------
    | Semantic Typography System (LOCKED)
    |--------------------------------------------------------------------------
    | No raw blacks or random grays in views.
    | Every text uses a semantic role.
    */
    'text' => [

        /* Small contextual labels */
        'eyebrow' => '
            text-xs
            tracking-[0.28em]
            uppercase
            text-slate-400
        ',

        /* Primary hero & major section headings */
        'heading_primary' => '
            text-slate-900
            font-extrabold
            tracking-tight
        ',

        /* Secondary headings */
        'heading_secondary' => '
            text-slate-800
            font-bold
            tracking-tight
        ',

        /* Body copy (primary reading text) */
        'body_primary' => '
            text-slate-600
            leading-relaxed
        ',

        /* Supporting / secondary text */
        'body_secondary' => '
            text-slate-500
            leading-relaxed
        ',

        /* Captions, disclaimers, meta */
        'caption' => '
            text-slate-400
            text-sm
        ',

        /* Accent emphasis */
        'accent' => '
            text-indigo-600
            font-medium
        ',

        /* Text on dark or image backgrounds */
        'inverse' => '
            text-white
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Background Emotion System
    |--------------------------------------------------------------------------
    | Light, expressive, premium — never flat white
    */
    'backgrounds' => [

        /* Page canvas */
        'page' => '
            bg-slate-100
        ',

        /* Default sections */
        'section' => '
            bg-white
        ',

        /* Soft alternating sections */
        'soft' => '
            bg-slate-50
        ',

        /* Hero cinematic backdrop */
        'hero' => '
            relative
            overflow-hidden
            bg-gradient-to-b
            from-slate-50
            via-white
            to-slate-100
        ',

        /* Accent-tinted zones */
        'accent' => '
            bg-gradient-to-br
            from-indigo-50
            via-white
            to-slate-100
        ',

        /* Highlight sweeps */
        'highlight' => '
            bg-gradient-to-r
            from-indigo-50/60
            via-white
            to-transparent
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hero Overlay & Contrast Lock (CRITICAL)
    |--------------------------------------------------------------------------
    | Guarantees readable text over images
    */
    'hero_overlay' => [

        /* Base image wrapper */
        'image_wrapper' => '
            absolute inset-0
            z-0
        ',

        /* Image styling */
        'image' => '
            w-full h-full
            object-cover
            object-center
        ',

        /* Darkening overlay (light text) */
        'overlay_dark' => '
            absolute inset-0
            bg-slate-900/40
            backdrop-blur-[1px]
        ',

        /* Lightening overlay (dark text) */
        'overlay_light' => '
            absolute inset-0
            bg-white/70
            backdrop-blur-[2px]
        ',

        /* Gradient fade for depth */
        'overlay_gradient' => '
            absolute inset-0
            bg-gradient-to-b
            from-slate-900/30
            via-transparent
            to-slate-100
        ',

        /* Content layer above image */
        'content' => '
            relative z-10
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Brand Color System
    |--------------------------------------------------------------------------
    | Used sparingly, intentionally
    */
    'colors' => [
        'primary_bg'   => 'bg-slate-900',
        'primary_text' => 'text-white',

        'accent_text'  => 'text-indigo-600',
        'accent_bg'    => 'bg-indigo-600',
        'accent_soft'  => 'bg-indigo-50 text-indigo-700',

        'border'       => 'border-slate-200',
        'divider'      => 'border-slate-100',

        'glow_idle'    => 'shadow-[0_0_0_0_rgba(99,102,241,0)]',
        'glow_hover'   => 'hover:shadow-[0_0_40px_-10px_rgba(99,102,241,0.35)]',
    ],

    /*
    |--------------------------------------------------------------------------
    | Card System
    |--------------------------------------------------------------------------
    */
    'cards' => [

        'base' => '
            bg-white
            border border-slate-200
            rounded-2xl
            shadow-sm
            transition-all
        ',

        'soft' => '
            bg-slate-50
            border border-slate-200
            rounded-2xl
        ',

        'interactive' => '
            bg-white
            border border-slate-200
            rounded-2xl
            shadow-sm
            hover:shadow-lg
            hover:-translate-y-0.5
            transition-all
        ',

        'feature' => '
            bg-white
            border border-slate-200
            rounded-3xl
            shadow-md
            hover:shadow-xl
            hover:-translate-y-1
            transition-all
        ',

        'accent' => '
            bg-white
            border border-indigo-100
            rounded-3xl
            shadow-md
            hover:shadow-[0_20px_60px_-20px_rgba(99,102,241,0.45)]
            transition-all
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Button System
    |--------------------------------------------------------------------------
    */
    'buttons' => [

        'primary' => '
            inline-flex items-center justify-center gap-2
            px-8 py-3.5
            rounded-xl
            bg-slate-900
            text-white
            text-sm font-semibold
            hover:bg-slate-800
            hover:shadow-lg
            transition-all
        ',

        'secondary' => '
            inline-flex items-center justify-center gap-2
            px-8 py-3.5
            rounded-xl
            border border-slate-300
            bg-white
            text-slate-700
            text-sm font-semibold
            hover:bg-slate-100
            transition-all
        ',

        'accent' => '
            inline-flex items-center justify-center gap-2
            px-8 py-3.5
            rounded-xl
            bg-indigo-600
            text-white
            text-sm font-semibold
            hover:bg-indigo-500
            hover:shadow-lg
            transition-all
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Styling
    |--------------------------------------------------------------------------
    */
    'media' => [
        'image' => '
            rounded-2xl
            object-cover
            shadow-sm
        ',

        'image_hover' => '
            hover:scale-[1.03]
            transition-transform
            duration-300
        ',

        'hero_image' => '
            rounded-3xl
            object-cover
            shadow-lg
        ',
    ],

    /*
    |--------------------------------------------------------------------------
    | Motion Presets
    |--------------------------------------------------------------------------
    */
    'motion' => [
        'fade_up'  => 'opacity-0 translate-y-4 animate-[fadeUp_0.6s_ease-out_forwards]',
        'fade_in'  => 'opacity-0 animate-[fadeIn_0.6s_ease-out_forwards]',
        'scale_in' => 'opacity-0 scale-95 animate-[scaleIn_0.5s_ease-out_forwards]',
    ],

    /*
    |--------------------------------------------------------------------------
    | Decorative Elements
    |--------------------------------------------------------------------------
    */
    'decorators' => [
        'accent_line' => '
            h-1 w-20 mx-auto
            bg-gradient-to-r
            from-indigo-400
            to-indigo-600
            rounded-full
        ',
    ],

];
