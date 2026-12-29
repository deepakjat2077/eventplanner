<?php
/**
 * Definition of every CRUD module in the admin panel.
 *
 * Adding a new managed table means adding one entry here — the list screen,
 * the add/edit form, validation, image handling and delete all come for free.
 *
 * Field types: text, textarea, html, number, date, select, image, switch
 */

declare(strict_types=1);

// Direct access is not allowed — this file is included by index.php.
if (!defined("APP_DIR")) { http_response_code(404); exit("Not found"); }

function adminModules(): array
{
    $statusField = ['name' => 'status', 'label' => 'Published', 'type' => 'switch', 'default' => 1, 'col' => 4];
    $sortField   = ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0, 'col' => 4,
                    'help' => 'Lower numbers appear first.'];

    return [

        // ---------------------------------------------------------- sliders
        'sliders' => [
            'table'    => 'sliders',
            'label'    => 'Home Slider',
            'singular' => 'Slide',
            'icon'     => 'slider',
            'order'    => 'sort_order, id',
            'columns'  => [
                'image' => ['label' => '', 'type' => 'thumb'],
                'title' => ['label' => 'Title', 'type' => 'html'],
                'sort_order' => ['label' => 'Order'],
                'status' => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'eyebrow',  'label' => 'Small label above the heading', 'type' => 'text', 'col' => 6],
                ['name' => 'title',    'label' => 'Heading', 'type' => 'text', 'required' => true, 'col' => 6,
                 'help' => 'You may use &lt;br&gt; to force a line break.'],
                ['name' => 'subtitle', 'label' => 'Sub-text', 'type' => 'textarea', 'col' => 12],
                ['name' => 'image',    'label' => 'Background image', 'type' => 'image', 'col' => 12,
                 'help' => 'Landscape, at least 1600 × 900 px. Leave empty to use the built-in artwork.'],
                // Only offered once the column exists (see README, "hero video").
                ...(columnExists('sliders', 'video') ? [[
                    'name' => 'video', 'label' => 'Background video (MP4 URL)', 'type' => 'text', 'col' => 12,
                    'help' => 'Optional. Upload an .mp4 to <code>assets/uploads/</code> and enter '
                            . '<code>/assets/uploads/your-file.mp4</code>. Keep it under ~5 MB, muted and looping. '
                            . 'The image above is used as the poster frame and as the fallback.',
                ]] : []),
                ['name' => 'btn_text', 'label' => 'Button text', 'type' => 'text', 'col' => 6],
                ['name' => 'btn_link', 'label' => 'Button link', 'type' => 'text', 'col' => 6,
                 'help' => 'A site path such as /contact, or a full URL.'],
                $sortField, $statusField,
            ],
        ],

        // --------------------------------------------------------- services
        'services' => [
            'table'    => 'services',
            'label'    => 'Services',
            'singular' => 'Service',
            'icon'     => 'service',
            'order'    => 'sort_order, id',
            'slug'     => 'title',
            'columns'  => [
                'image'      => ['label' => '', 'type' => 'thumb'],
                'title'      => ['label' => 'Service'],
                'price_from' => ['label' => 'From'],
                'featured'   => ['label' => 'On home', 'type' => 'status'],
                'sort_order' => ['label' => 'Order'],
                'status'     => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'title',      'label' => 'Service title', 'type' => 'text', 'required' => true, 'col' => 8],
                ['name' => 'price_from', 'label' => 'Price from', 'type' => 'text', 'col' => 4,
                 'help' => 'Shown as "From …". Leave empty to hide.'],
                ['name' => 'icon',       'label' => 'Icon', 'type' => 'select', 'col' => 4, 'options' => [
                    'rings' => 'Rings', 'palm' => 'Palm / destination', 'flower' => 'Flower / decor',
                    'guests' => 'Guests', 'dining' => 'Dining', 'music' => 'Music',
                    'briefcase' => 'Corporate', 'camera' => 'Camera',
                ]],
                ['name' => 'short_desc', 'label' => 'Short description', 'type' => 'textarea', 'col' => 12,
                 'help' => 'One or two sentences — used on the cards.'],
                ['name' => 'description','label' => 'Full description', 'type' => 'html', 'col' => 12,
                 'help' => 'Basic HTML allowed: &lt;p&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;.'],
                ['name' => 'image',      'label' => 'Banner image', 'type' => 'image', 'col' => 12],
                ['name' => 'featured',   'label' => 'Show on home page', 'type' => 'switch', 'default' => 1, 'col' => 4],
                $sortField, $statusField,
            ],
        ],

        // ------------------------------------------------------- portfolios
        'portfolios' => [
            'table'    => 'portfolios',
            'label'    => 'Portfolio',
            'singular' => 'Project',
            'icon'     => 'portfolio',
            'order'    => 'event_date DESC, id DESC',
            'slug'     => 'title',
            'extra'    => 'images',
            'columns'  => [
                'cover_image'  => ['label' => '', 'type' => 'thumb'],
                'title'        => ['label' => 'Project'],
                'couple_names' => ['label' => 'Clients'],
                'city'         => ['label' => 'City'],
                'event_date'   => ['label' => 'Date', 'type' => 'date'],
                'featured'     => ['label' => 'Featured', 'type' => 'status'],
                'status'       => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'title',        'label' => 'Project title', 'type' => 'text', 'required' => true, 'col' => 8],
                ['name' => 'event_type',   'label' => 'Event type', 'type' => 'text', 'col' => 4],
                ['name' => 'couple_names', 'label' => 'Client / couple names', 'type' => 'text', 'col' => 6],
                ['name' => 'guest_count',  'label' => 'Guest count', 'type' => 'text', 'col' => 6],
                ['name' => 'venue',        'label' => 'Venue', 'type' => 'text', 'col' => 6],
                ['name' => 'city',         'label' => 'City', 'type' => 'text', 'col' => 3],
                ['name' => 'event_date',   'label' => 'Event date', 'type' => 'date', 'col' => 3],
                ['name' => 'description',  'label' => 'Write-up', 'type' => 'html', 'col' => 12],
                ['name' => 'cover_image',  'label' => 'Cover image', 'type' => 'image', 'col' => 12,
                 'help' => 'Portrait works best (4:5).'],
                ['name' => 'featured',     'label' => 'Feature at the top', 'type' => 'switch', 'default' => 0, 'col' => 4],
                $statusField,
            ],
        ],

        // ----------------------------------------------- gallery categories
        'gallery_categories' => [
            'table'    => 'gallery_categories',
            'label'    => 'Gallery Albums',
            'singular' => 'Album',
            'icon'     => 'album',
            'order'    => 'sort_order, id',
            'slug'     => 'name',
            'columns'  => [
                'name'       => ['label' => 'Album'],
                'slug'       => ['label' => 'URL'],
                'sort_order' => ['label' => 'Order'],
                'status'     => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Album name', 'type' => 'text', 'required' => true, 'col' => 8],
                $sortField, $statusField,
            ],
        ],

        // ---------------------------------------------------------- gallery
        'galleries' => [
            'table'    => 'galleries',
            'label'    => 'Gallery Photos',
            'singular' => 'Photo',
            'icon'     => 'gallery',
            'order'    => 'sort_order, id DESC',
            'bulk_image' => true,
            'columns'  => [
                'image'       => ['label' => '', 'type' => 'thumb'],
                'title'       => ['label' => 'Caption'],
                'category_id' => ['label' => 'Album', 'type' => 'lookup',
                                  'lookup' => ['gallery_categories', 'name']],
                'sort_order'  => ['label' => 'Order'],
                'status'      => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'image',       'label' => 'Photo', 'type' => 'image', 'col' => 12, 'required_on_create' => true],
                ['name' => 'title',       'label' => 'Caption / alt text', 'type' => 'text', 'col' => 8],
                ['name' => 'category_id', 'label' => 'Album', 'type' => 'select', 'col' => 4,
                 'options_from' => ['gallery_categories', 'id', 'name']],
                $sortField, $statusField,
            ],
        ],

        // ----------------------------------------------------- testimonials
        'testimonials' => [
            'table'    => 'testimonials',
            'label'    => 'Testimonials',
            'singular' => 'Testimonial',
            'icon'     => 'quote',
            'order'    => 'sort_order, id',
            'columns'  => [
                'photo'      => ['label' => '', 'type' => 'thumb'],
                'name'       => ['label' => 'Client'],
                'event_type' => ['label' => 'Event'],
                'rating'     => ['label' => 'Rating'],
                'sort_order' => ['label' => 'Order'],
                'status'     => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'name',       'label' => 'Client name', 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'event_type', 'label' => 'Event type', 'type' => 'text', 'col' => 3],
                ['name' => 'city',       'label' => 'City', 'type' => 'text', 'col' => 3],
                ['name' => 'rating',     'label' => 'Rating', 'type' => 'select', 'col' => 4, 'default' => 5,
                 'options' => [5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star']],
                ['name' => 'message',    'label' => 'Review text', 'type' => 'textarea', 'required' => true, 'col' => 12],
                ['name' => 'photo',      'label' => 'Client photo', 'type' => 'image', 'col' => 12,
                 'help' => 'Optional — a square photo. If empty, the initial is shown.'],
                $sortField, $statusField,
            ],
        ],

        // ------------------------------------------------------------- team
        'team' => [
            'table'    => 'team',
            'label'    => 'Team',
            'singular' => 'Member',
            'icon'     => 'team',
            'order'    => 'sort_order, id',
            'columns'  => [
                'photo'       => ['label' => '', 'type' => 'thumb'],
                'name'        => ['label' => 'Name'],
                'designation' => ['label' => 'Role'],
                'sort_order'  => ['label' => 'Order'],
                'status'      => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'name',        'label' => 'Full name', 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'designation', 'label' => 'Designation', 'type' => 'text', 'col' => 6],
                ['name' => 'bio',         'label' => 'Short bio', 'type' => 'textarea', 'col' => 12],
                ['name' => 'photo',       'label' => 'Photo', 'type' => 'image', 'col' => 12,
                 'help' => 'Portrait, 3:4.'],
                ['name' => 'instagram',   'label' => 'Instagram URL', 'type' => 'text', 'col' => 6],
                ['name' => 'linkedin',    'label' => 'LinkedIn URL', 'type' => 'text', 'col' => 6],
                $sortField, $statusField,
            ],
        ],

        // ------------------------------------------------------------- blog
        'posts' => [
            'table'    => 'posts',
            'label'    => 'Blog Posts',
            'singular' => 'Post',
            'icon'     => 'post',
            'order'    => 'published_at DESC, id DESC',
            'slug'     => 'title',
            'columns'  => [
                'image'        => ['label' => '', 'type' => 'thumb'],
                'title'        => ['label' => 'Title'],
                'category'     => ['label' => 'Category'],
                'published_at' => ['label' => 'Published', 'type' => 'date'],
                'status'       => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'title',        'label' => 'Post title', 'type' => 'text', 'required' => true, 'col' => 8],
                ['name' => 'category',     'label' => 'Category', 'type' => 'text', 'col' => 4],
                ['name' => 'excerpt',      'label' => 'Excerpt', 'type' => 'textarea', 'col' => 12,
                 'help' => 'Shown on the blog cards and in search results.'],
                ['name' => 'content',      'label' => 'Article', 'type' => 'html', 'col' => 12, 'rows' => 18],
                ['name' => 'image',        'label' => 'Featured image', 'type' => 'image', 'col' => 12],
                ['name' => 'author',       'label' => 'Author', 'type' => 'text', 'col' => 6],
                ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'date', 'col' => 6],
                ['name' => 'meta_title',   'label' => 'SEO title', 'type' => 'text', 'col' => 12],
                ['name' => 'meta_desc',    'label' => 'SEO description', 'type' => 'textarea', 'col' => 12],
                $statusField,
            ],
        ],

        // ------------------------------------------------------------- faqs
        'faqs' => [
            'table'    => 'faqs',
            'label'    => 'FAQs',
            'singular' => 'FAQ',
            'icon'     => 'faq',
            'order'    => 'sort_order, id',
            'columns'  => [
                'question'   => ['label' => 'Question'],
                'sort_order' => ['label' => 'Order'],
                'status'     => ['label' => 'Status', 'type' => 'status'],
            ],
            'fields' => [
                ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'required' => true, 'col' => 12],
                ['name' => 'answer',   'label' => 'Answer', 'type' => 'textarea', 'required' => true, 'col' => 12],
                $sortField, $statusField,
            ],
        ],

        // ------------------------------------------------------------ admins
        'admins' => [
            'table'      => 'admins',
            'label'      => 'Admin Users',
            'singular'   => 'User',
            'icon'       => 'user',
            'order'      => 'id',
            'super_only' => true,
            'columns'    => [
                'name'       => ['label' => 'Name'],
                'email'      => ['label' => 'Email'],
                'role'       => ['label' => 'Role'],
                'last_login' => ['label' => 'Last login', 'type' => 'datetime'],
            ],
            'fields' => [
                ['name' => 'name',     'label' => 'Name', 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'email',    'label' => 'Email', 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'role',     'label' => 'Role', 'type' => 'select', 'col' => 6, 'default' => 'editor',
                 'options' => ['editor' => 'Editor — content only', 'super' => 'Super admin — everything']],
                ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'col' => 6,
                 'help' => 'Leave empty when editing to keep the current password.'],
            ],
        ],
    ];
}
