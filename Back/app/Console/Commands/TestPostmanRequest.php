<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Requests\StoremoduleRequest;
use App\Http\Controllers\ModuleController;
use Illuminate\Http\Request;

class TestPostmanRequest extends Command
{
    protected $signature = 'test:postman-request';
    protected $description = 'Test the same request that would come from Postman';

    public function handle()
    {
        $this->info('Testing Postman-like request...');
        
        try {
            // Simulate the request data that was sent from Postman
            $requestData = [
                'title' => 'Hijo de 9 - Test Postman',
                'description' => 'Hijo del módulo 9',
                'contenido' => 'Este módulo cubre los fundamentos de la programación: variables, estructuras de control, funciones y programación orientada a objetos.',
                'introduction' => 'Aprende los conceptos básicos de programación de manera práctica',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.3.1',
                'parent_module_id' => 9,  // This should make it a child of module 9
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            // Create a request object
            $request = Request::create('/api/modules', 'POST', $requestData);
            $request->headers->set('Content-Type', 'application/json');
            
            // Validate the request
            $storeRequest = new StoremoduleRequest();
            $storeRequest->replace($requestData);
            
            $this->info('Request data:');
            $this->info(json_encode($requestData, JSON_PRETTY_PRINT));
            
            // Test with ModuleController
            $controller = app(ModuleController::class);
            $response = $controller->store($storeRequest);
            
            $responseData = json_decode($response->getContent(), true);
            $this->info('Response:');
            $this->info(json_encode($responseData, JSON_PRETTY_PRINT));
            
            if ($response->getStatusCode() === 201) {
                $this->info('SUCCESS: Module created successfully!');
                if (isset($responseData['data']['id'])) {
                    $this->info("Module ID: {$responseData['data']['id']}");
                    
                    // Check the version created
                    $moduleId = $responseData['data']['id'];
                    $version = \App\Models\Version::where('entity_type', 'module')
                        ->where('entity_id', $moduleId)
                        ->first();
                        
                    if ($version) {
                        $this->info("Version number: {$version->version_number}");
                        $this->info("Parent version ID: {$version->parent_version_id}");
                    }
                }
            } else {
                $this->error('ERROR: Request failed');
            }
            
        } catch (\Exception $e) {
            $this->error('ERROR: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}