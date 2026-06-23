<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\KulinerModel;

/**
 * @internal
 */
class ReviewRatingTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    
    protected $migrate = true;
    protected $refresh = true;

    public function testRataRataRatingDihitungKetikaTambahReview()
    {
        $kulinerModel = new KulinerModel();
        
        $kuliner_id = $kulinerModel->insert([
            'name'           => 'Test Kuliner',
            'slug'           => 'test-kuliner',
            'address'        => 'Test Address',
            'category_id'    => 1,
            'contributor_id' => 1,
            'status'         => 'approved',
        ]);

        $db = db_connect();
        $db->table('reviews')->insertBatch([
            [
                'kuliner_id' => $kuliner_id,
                'user_id'    => 1,
                'rating'     => 4,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kuliner_id' => $kuliner_id,
                'user_id'    => 2,
                'rating'     => 5,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);

        $kulinerModel->updateAverageRating($kuliner_id);

        $updated = $kulinerModel->find($kuliner_id);
        $this->assertEquals(4.50, $updated['average_rating']);
    }
}
