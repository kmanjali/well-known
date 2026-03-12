<?php

namespace App\Http\Controllers\Google;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Google\Cloud\Storage\StorageClient;
use Google\Cloud\Vision\V1\ProductSearchClient;
use DB;

class ProductSetController extends Controller
{
    function createProductSet($projectId, $location, $productSetId, $displayName) {
        $client = new ProductSearchClient();

        $formattedParent = $client->locationName($projectId, $location);

        $productSet = new \Google\Cloud\Vision\V1\ProductSet();
        $productSet->setDisplayName($displayName);

        $response = $client->createProductSet($formattedParent, $productSetId, $productSet);

        $client->close();

        return $response->getName(); // This is the full resource name of the Product Set
    }
}
