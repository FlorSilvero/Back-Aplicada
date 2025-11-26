<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Version;
use Illuminate\Support\Facades\DB;

class DebugVersions extends Command
{
    protected $signature = 'debug:versions';
    protected $description = 'Debug version relationships';

    public function handle()
    {
        $this->info('Debugging version relationships...');
        
        // Show all versions
        $this->info('All versions in database:');
        $versions = Version::select('id', 'version_number', 'entity_type', 'entity_id', 'parent_version_id', 'status')
            ->orderBy('id')
            ->get();
            
        foreach ($versions as $version) {
            $this->info("ID: {$version->id}, Version: {$version->version_number}, Entity: {$version->entity_type}:{$version->entity_id}, Parent: {$version->parent_version_id}, Status: {$version->status}");
        }
        
        // Check module 9 specifically
        $this->info("\nChecking module ID=9:");
        $module9Version = Version::where('entity_type', 'module')
            ->where('entity_id', 9)
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->first();
            
        if ($module9Version) {
            $this->info("Module 9 latest version: {$module9Version->version_number} (Version ID: {$module9Version->id})");
            
            // Check children of this version
            $children = Version::where('parent_version_id', $module9Version->id)->get();
            $this->info("Children of version {$module9Version->id}:");
            foreach ($children as $child) {
                $this->info("  - Version: {$child->version_number} (Entity: {$child->entity_type}:{$child->entity_id})");
            }
        } else {
            $this->error("No published version found for module 9");
        }
        
        return 0;
    }
}