<?php

namespace Controllers;

use Database\Dao\PartsDao;

class PartsController extends BaseController
{
    private PartsDao $partsDao;

    public function __construct()
    {
        $this->partsDao = new PartsDao();
    }

    // /random/part
    public function showRandomPart(array $query): void
    {
        $part = $this->partsDao->findRandomPart();

        if (!$part) {
            echo "No part found.";
            return;
        }

        $this->render('random-part', ['part' => $part]);
    }

    // /parts?id=◯
    public function showById(array $query): void
    {
        if (empty($query['id'])) {
            echo "id is required.";
            return;
        }

        $id = (int)$query['id'];

        $part = $this->partsDao->findById($id);

        if (!$part) {
            echo "No part found with ID: {$id}";
            return;
        }

        $this->render('parts', ['part' => $part]);
    }

    public function search(array $query): void
    {
        $keyword = trim($query['keyword'] ?? '');

        if ($keyword === '') {
            echo "keyword is required.";
            return;
        }

        $parts = $this->partsDao->searchByKeyword($keyword);

        $this->render('parts-search', [
            'keyword' => $keyword,
            'parts'   => $parts,
        ]);
    }
}
