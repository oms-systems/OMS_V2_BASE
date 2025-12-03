<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\SubCategoryModel;
use App\Models\SupplierModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InventoryModel;

class InventoryApiController extends BaseController
{

    public function healthCheck()
    {
        return $this->response->setJSON(['health' => 'ok']);
    }


    public function addInventoryItem()
    {

        $show_only = $this->request->getPost('show_only_select');
        $show_only_arr = explode(',', $show_only);

        $data = [
            'product_name' => $this->request->getPost('inventory_item_name'),
            'product_desc' => $this->request->getPost('inventory_item_desc'),
            'is_online' => in_array('online', $show_only_arr),
            'is_pos'    => in_array('pos', $show_only_arr),
            'product_image' => $this->request->getPost('inventory_image_url'),
            'category' => $this->request->getPost('inventory_category_select'),
            'sub_category' => $this->request->getPost('inventory_sub_category_select'),
            'product_remark' => $this->request->getPost('product_remark'),
            'brand' => $this->request->getPost('inventory_brand'),
            'qty' => $this->request->getPost('inventory_qty'),
            'price' => $this->request->getPost('inventory_price'),
            'max_price' => $this->request->getPost('inventory_max_price'),
            'min_price' => $this->request->getPost('inventory_min_price'),
            'sku_id' => $this->request->getPost('inventory_sku_id'),
            'gst_price' => $this->request->getPost('inventory_gst_price'),
            'supplier_name' => $this->request->getPost('inventory_supplier_name'),
            'supplier_id' => $this->request->getPost('inventory_supplier_id')
        ];

        $model = new InventoryModel();
        $insertedId = $model->insert($data);

        if (true) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice created successfully',
                'id' => $insertedId,
            ]);
        } else {

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create invoice',
                'errors' => ''
            ]);
        }
    }
}
