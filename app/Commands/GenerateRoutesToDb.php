<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class GenerateRoutesToDb extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'generate:routes-to-db';
    protected $description = 'Auto-generate slugs from Routes.php and insert into database';

    public function run(array $params)
    {
        $routesPath = APPPATH . 'Config/Routes.php';
        $content = file_get_contents($routesPath);

        preg_match_all('/\$routes->(get|post|put|delete|group)\([\'"]([^\'"]+)[\'"],\s*(?:[\'"]([^:]+)::([^\'"]+)[\'"])?/', $content, $matches, PREG_SET_ORDER);

        $db = Database::connect();
        foreach ($matches as $match) {
            $slug = $match[2];
            $type = $match[1];
            $label = isset($match[4]) ? ucwords(str_replace('_', ' ', $match[4])) : 'Group: ' . $slug;

            // Optional: check if already exists to prevent duplicate insert
            $exists = $db->table('page_registry')->where('slug', $slug)->get()->getRow();
            if (!$exists) {
                $db->table('page_registry')->insert([
                    'slug'  => $slug,
                    'label' => $label,
                    'type'  => $type,
                ]);
                CLI::write("Inserted: $slug → $label", 'green');
            } else {
                CLI::write("Skipped (exists): $slug", 'yellow');
            }
        }

        CLI::write("✅ Done inserting routes to DB.", 'cyan');
    }
}