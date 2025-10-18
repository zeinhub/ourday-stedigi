<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemplateMaster extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('template_masters')->insert([
            'name' => 'Classic Elegant',
            'description' => 'Template dengan gaya klasik dan elegan untuk acara formal.',
            'json_template' =>
                json_encode([
                    "schema" => [
                        "groom" => [
                            "name" => "",
                            "nickname" => "",
                            "father_name" => "",
                            "mother_name" => "",
                        ],
                        "bride" => [
                            "name" => "",
                            "nickname" => "",
                            "father_name" => "",
                            "mother_name" => "",
                        ],
                        "wedding_ceremony" => [
                            "date" => "YYYY-MM-DD",
                            "start_time" => "HH:mm",
                            "end_time" => "HH:mm",
                            "venue" => "",
                            "address" => "",
                            "map_link" => "",
                        ],
                        "wedding_reception" => [
                            "date" => "YYYY-MM-DD",
                            "start_time" => "HH:mm",
                            "end_time" => "HH:mm",
                            "venue" => "",
                            "address" => "",
                            "map_link" => "",
                        ],
                        "media" => [],
                        "gift_details" => ["bank_account" => [], "address" => ""],
                        "theme" => [
                            "primary" => "#c45a3b",
                            "background" => "#fffaf7",
                            "font" => "Poppins",
                        ],
                        "options" => ["show_countdown" => true, "music_url" => ""],
                    ],
                    "form" => [
                        [
                            "label" => "Groom Name",
                            "component" => "input",
                            "type" => "text",
                            "path" => "groom.name",
                            "rules" => "required|string|max:120",
                            "placeholder" => "John Doe",
                        ],
                        [
                            "label" => "Groom Nickname",
                            "component" => "input",
                            "type" => "text",
                            "path" => "groom.nickname",
                            "rules" => "nullable|string|max:50",
                        ],
                        [
                            "label" => "Bride Name",
                            "component" => "input",
                            "type" => "text",
                            "path" => "bride.name",
                            "rules" => "required|string|max:120",
                        ],
                        [
                            "label" => "Ceremony Date",
                            "component" => "input",
                            "type" => "date",
                            "path" => "wedding_ceremony.date",
                            "rules" => "required|date",
                        ],
                        [
                            "label" => "Ceremony Time",
                            "component" => "group",
                            "children" => [
                                [
                                    "label" => "Start",
                                    "component" => "input",
                                    "type" => "time",
                                    "path" => "wedding_ceremony.start_time",
                                    "rules" => "required|date_format:H:i",
                                ],
                                [
                                    "label" => "End",
                                    "component" => "input",
                                    "type" => "time",
                                    "path" => "wedding_ceremony.end_time",
                                    "rules" => "nullable|date_format:H:i",
                                ],
                            ],
                        ],
                        [
                            "label" => "Reception Enabled?",
                            "component" => "select",
                            "path" => "options.reception_enabled",
                            "options" => [
                                ["label" => "Yes", "value" => true],
                                ["label" => "No", "value" => false],
                            ],
                            "rules" => "required|boolean",
                            "default" => true,
                        ],
                        [
                            "label" => "Reception Block",
                            "component" => "fieldset",
                            "visible_if" => [
                                "path" => "options.reception_enabled",
                                "equals" => true,
                            ],
                            "children" => [
                                [
                                    "label" => "Date",
                                    "component" => "input",
                                    "type" => "date",
                                    "path" => "wedding_reception.date",
                                    "rules" =>
                                        "required_if:options.reception_enabled,true|date",
                                ],
                                [
                                    "label" => "Start",
                                    "component" => "input",
                                    "type" => "time",
                                    "path" => "wedding_reception.start_time",
                                    "rules" => "nullable|date_format:H:i",
                                ],
                                [
                                    "label" => "Venue",
                                    "component" => "input",
                                    "type" => "text",
                                    "path" => "wedding_reception.venue",
                                    "rules" => "nullable|string|max:255",
                                ],
                            ],
                        ],
                        [
                            "label" => "Gallery",
                            "component" => "repeater",
                            "path" => "media",
                            "item_label" => "Media Item",
                            "children" => [
                                [
                                    "label" => "Type",
                                    "component" => "select",
                                    "path" => "$.type",
                                    "options" => [
                                        ["label" => "Image", "value" => "image"],
                                        ["label" => "Video", "value" => "video"],
                                    ],
                                    "rules" => "required|in:image,video",
                                ],
                                [
                                    "label" => "URL",
                                    "component" => "input",
                                    "type" => "url",
                                    "path" => "$.url",
                                    "rules" => "required|url",
                                ],
                                [
                                    "label" => "Description",
                                    "component" => "textarea",
                                    "path" => "$.description",
                                    "rules" => "nullable|string|max:500",
                                ],
                            ],
                        ],
                        [
                            "label" => "Gift Bank Accounts",
                            "component" => "repeater",
                            "path" => "gift_details.bank_account",
                            "children" => [
                                [
                                    "label" => "Bank Name",
                                    "component" => "input",
                                    "type" => "text",
                                    "path" => "$.bank_name",
                                    "rules" => "required|string|max:120",
                                ],
                                [
                                    "label" => "Account Number",
                                    "component" => "input",
                                    "type" => "text",
                                    "path" => "$.account_number",
                                    "rules" => "required|string|max:50",
                                ],
                                [
                                    "label" => "Account Holder",
                                    "component" => "input",
                                    "type" => "text",
                                    "path" => "$.account_holder",
                                    "rules" => "required|string|max:120",
                                ],
                            ],
                        ],
                        [
                            "label" => "Theme",
                            "component" => "group",
                            "children" => [
                                [
                                    "label" => "Primary Color",
                                    "component" => "input",
                                    "type" => "color",
                                    "path" => "theme.primary",
                                    "rules" => "required|string",
                                ],
                                [
                                    "label" => "Background Color",
                                    "component" => "input",
                                    "type" => "color",
                                    "path" => "theme.background",
                                    "rules" => "required|string",
                                ],
                                [
                                    "label" => "Font Family",
                                    "component" => "select",
                                    "path" => "theme.font",
                                    "options" => [
                                        ["label" => "Poppins", "value" => "Poppins"],
                                        ["label" => "Inter", "value" => "Inter"],
                                        [
                                            "label" => "Playfair Display",
                                            "value" => "Playfair Display",
                                        ],
                                    ],
                                    "rules" => "required|string",
                                ],
                            ],
                        ],
                    ],
                    "public_features" => [
                        "guestbook" => [
                            "enabled" => true,
                            "moderation" => "manual",
                            "max_length" => 500,
                            "rate_limit_per_ip_per_hour" => 10,
                            "allow_emojis" => true,
                        ],
                        "rsvp" => [
                            "enabled" => true,
                            "ask_pax" => true,
                            "pax_max" => 5,
                            "collect" => ["name", "phone", "message"],
                            "status_options" => ["will_attend", "maybe", "decline"],
                        ],
                    ],
                    'preview_url' => 'https://example.com/previews/classic-elegant.jpg',
                ]),
        ]);
    }
}
