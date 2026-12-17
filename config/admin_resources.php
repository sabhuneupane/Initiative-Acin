<?php

use App\Models\Client;
use App\Models\CompanyStatistic;
use App\Models\Event;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\Sector;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;

/*
 * Definitions driving the generic admin CRUD screens.
 * Field types: text, textarea, number, date, boolean, select, file, image.
 * "options" for a select is [Model::class, 'label column'].
 */

return [
    'services' => [
        'label' => 'Services',
        'model' => Service::class,
        'title_field' => 'name',
        'order' => ['sort_order', 'name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
            'icon' => ['type' => 'text', 'label' => 'Font Awesome icon (e.g. fa-search)'],
            'description' => ['type' => 'textarea'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'sectors' => [
        'label' => 'Expertise / Sectors',
        'model' => Sector::class,
        'title_field' => 'name',
        'order' => ['sort_order', 'name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
            'icon' => ['type' => 'text', 'label' => 'Font Awesome icon (e.g. fa-leaf)'],
            'description' => ['type' => 'textarea'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'projects' => [
        'label' => 'Projects',
        'model' => Project::class,
        'title_field' => 'title',
        'order' => ['sort_order', 'title'],
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'client_organization' => ['type' => 'text', 'label' => 'Client organization'],
            'sector_id' => ['type' => 'select', 'label' => 'Sector', 'options' => [Sector::class, 'name']],
            'service_id' => ['type' => 'select', 'label' => 'Service', 'options' => [Service::class, 'name']],
            'location' => ['type' => 'text'],
            'start_date' => ['type' => 'date'],
            'completion_date' => ['type' => 'date'],
            'status' => ['type' => 'select', 'choices' => ['ongoing' => 'Ongoing', 'completed' => 'Completed']],
            'description' => ['type' => 'textarea'],
            'scope_of_work' => ['type' => 'textarea'],
            'image' => ['type' => 'image'],
            'featured' => ['type' => 'boolean'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'clients' => [
        'label' => 'Clients',
        'model' => Client::class,
        'title_field' => 'name',
        'order' => ['sort_order', 'name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
            'description' => ['type' => 'textarea'],
            'logo' => ['type' => 'image'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'team' => [
        'label' => 'Team Members',
        'model' => TeamMember::class,
        'title_field' => 'name',
        'order' => ['sort_order', 'name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
            'position' => ['type' => 'text'],
            'bio' => ['type' => 'textarea'],
            'photo' => ['type' => 'image'],
            'featured' => ['type' => 'boolean'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'publications' => [
        'label' => 'Publications',
        'model' => Publication::class,
        'title_field' => 'title',
        'order' => ['sort_order', 'title'],
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'author' => ['type' => 'text'],
            'publication_category_id' => ['type' => 'select', 'label' => 'Category', 'options' => [PublicationCategory::class, 'name']],
            'publication_date' => ['type' => 'date'],
            'description' => ['type' => 'textarea'],
            'pdf_path' => ['type' => 'file', 'label' => 'PDF file'],
            'featured' => ['type' => 'boolean'],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'news' => [
        'label' => 'News',
        'model' => News::class,
        'title_field' => 'title',
        'order' => ['published_at', 'title'],
        'order_direction' => 'desc',
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'excerpt' => ['type' => 'textarea'],
            'content' => ['type' => 'textarea'],
            'image' => ['type' => 'image'],
            'published' => ['type' => 'boolean'],
            'published_at' => ['type' => 'date', 'label' => 'Published date'],
        ],
    ],
    'events' => [
        'label' => 'Events',
        'model' => Event::class,
        'title_field' => 'title',
        'order' => ['event_date', 'title'],
        'order_direction' => 'desc',
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'description' => ['type' => 'textarea'],
            'event_date' => ['type' => 'date'],
            'location' => ['type' => 'text'],
            'published' => ['type' => 'boolean'],
        ],
    ],
    'gallery' => [
        'label' => 'Gallery Images',
        'model' => GalleryImage::class,
        'title_field' => 'caption',
        'order' => ['sort_order', 'id'],
        'fields' => [
            'caption' => ['type' => 'text', 'required' => true],
            'gallery_category_id' => ['type' => 'select', 'label' => 'Category', 'options' => [GalleryCategory::class, 'name']],
            'path' => ['type' => 'image', 'label' => 'Image', 'required' => true],
            'published' => ['type' => 'boolean'],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'testimonials' => [
        'label' => 'Testimonials',
        'model' => Testimonial::class,
        'title_field' => 'name',
        'order' => ['name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
            'position' => ['type' => 'text'],
            'content' => ['type' => 'textarea', 'required' => true],
            'photo' => ['type' => 'image'],
            'published' => ['type' => 'boolean'],
        ],
    ],
    'statistics' => [
        'label' => 'Homepage Statistics',
        'model' => CompanyStatistic::class,
        'title_field' => 'label',
        'order' => ['sort_order', 'label'],
        'fields' => [
            'label' => ['type' => 'text', 'required' => true],
            'value' => ['type' => 'text', 'required' => true],
            'sort_order' => ['type' => 'number'],
        ],
    ],
    'publication-categories' => [
        'label' => 'Publication Categories',
        'model' => PublicationCategory::class,
        'title_field' => 'name',
        'order' => ['name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
        ],
    ],
    'gallery-categories' => [
        'label' => 'Gallery Categories',
        'model' => GalleryCategory::class,
        'title_field' => 'name',
        'order' => ['name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
        ],
    ],
    'project-categories' => [
        'label' => 'Project Categories',
        'model' => ProjectCategory::class,
        'title_field' => 'name',
        'order' => ['name'],
        'fields' => [
            'name' => ['type' => 'text', 'required' => true],
        ],
    ],
    'inquiries' => [
        'label' => 'Contact Inquiries',
        'model' => Inquiry::class,
        'title_field' => 'subject',
        'order' => ['created_at'],
        'order_direction' => 'desc',
        'readonly' => true,
        'fields' => [
            'reference_number' => ['type' => 'text', 'label' => 'Reference'],
            'name' => ['type' => 'text'],
            'organization' => ['type' => 'text'],
            'email' => ['type' => 'text'],
            'phone' => ['type' => 'text'],
            'country' => ['type' => 'text'],
            'subject' => ['type' => 'text'],
            'service' => ['type' => 'text'],
            'message' => ['type' => 'textarea'],
            'status' => ['type' => 'select', 'choices' => ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'closed' => 'Closed']],
        ],
    ],
];
