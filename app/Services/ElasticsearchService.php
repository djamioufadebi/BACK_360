<?php

namespace App\Services;

use Elastic\Elasticsearch\Client;

class ElasticsearchService
{
    public function __construct(protected Client $client) {}

    public function index($index, $id, $body)
    {
        // Si elasticsearch est désactivé
        if (elasticsearchIsActive()) {
            return;
        }

        return $this->client->index([
            'index' => $index,
            'id' => $id,
            'body' => $body,
        ]);
    }

    public function search($index, $query)
    {
        // Si elasticsearch est désactivé
        if (elasticsearchIsActive()) {
            return collect();
        }
        $results = $this->client->search([
            'index' => $index,
            'body' => $query,
        ]);

        return collect($results['hits']['hits'] ?? [])->pluck('_source');
    }

    public function deleteIndex($index)
    {
        // Si elasticsearch est désactivé
        if (elasticsearchIsActive()) {
            return;
        }
        if ($this->client->indices()->exists(['index' => $index])) {
            $this->client->indices()->delete(['index' => $index]);
        }
        // return $this->client->delete([
        //     'index' => $index,
        //     'id' => $id,
        // ]);
    }

    public function createIndex($index)
    {
        if (! elasticsearchIsActive()) {
            return;
        }

        // Vérifier si l’index existe déjà
        if ($this->client->indices()->exists(['index' => $index])) {
            return; // On ne recrée pas l’index
        }

        $this->client->indices()->create([
            'index' => $index,
            'body' => [
                'settings' => [
                    'index' => [
                        'max_ngram_diff' => 13,
                    ],
                    'analysis' => [
                        'filter' => [
                            'ngram_filter' => [
                                'type' => 'ngram',
                                'min_gram' => 2,
                                'max_gram' => 15,
                            ],
                        ],
                        'analyzer' => [
                            'ngram_analyzer' => [
                                'tokenizer' => 'standard',
                                'filter' => ['lowercase', 'ngram_filter'],
                            ],
                        ],
                    ],
                ],
                'mappings' => [
                    'properties' => [
                        'name' => [
                            'type' => 'text',
                            'analyzer' => 'ngram_analyzer',
                            'search_analyzer' => 'standard',
                        ],
                        'description' => [
                            'type' => 'text',
                            'analyzer' => 'ngram_analyzer',
                            'search_analyzer' => 'standard',
                        ],
                    ],
                ],
            ],
        ]);
    }
}
