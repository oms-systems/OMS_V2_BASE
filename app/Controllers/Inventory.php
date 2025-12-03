<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\SubCategoryModel;
use App\Models\SupplierModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InventoryModel;

class Inventory extends BaseController
{
    public function index()
    {
        return view('inventory/view');
    }

    public function getAllInventoryItems()
    {
        $model = new InventoryModel();
        $data = $model->where('deleted_at', null)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }


    public function getAllBrand()
    {
        $model = new BrandModel();
        $data = $model->where('is_removed', 0)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }



    public function getCategory()
    {
        $model = new CategoryModel();
        $data = $model->where('is_removed', 0)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }


    public function getSubCategory()
    {
        $model = new SubCategoryModel();
        $data = $model->where('is_removed', 0)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }

    public function getSupplier()
    {
        $model = new SupplierModel();
        $data = $model->where('is_removed', 0)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }


    public function getItem($id)
    {
        $model = new \App\Models\InventoryModel();

        $invoices = $model->where('id', $id)->find();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }


    public function updateInventoryItem()
    {

        $id = $this->request->getPost('edit_inventory_item_id');
        $show_only = $this->request->getPost('edit_show_only_select');
        $show_only_arr = explode(',', $show_only);

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = [
            'product_name' => $this->request->getPost('edit_inventory_item_name'),
            'product_desc' => $this->request->getPost('edit_inventory_item_desc'),
            'is_online' => in_array('online', $show_only_arr),
            'is_pos'    => in_array('pos', $show_only_arr),
            'product_image' => $this->request->getPost('edit_inventory_image_url'),
            'category' => $this->request->getPost('edit_inventory_category_select'),
            'sub_category' => $this->request->getPost('edit_inventory_sub_category_select'),
            'product_remark' => $this->request->getPost('edit_product_remark'),
            'brand' => $this->request->getPost('edit_inventory_inventory_brand'),
            'qty' => $this->request->getPost('edit_inventory_qty'),
            'price' => $this->request->getPost('edit_inventory_price'),
            'max_price' => $this->request->getPost('edit_inventory_max_price'),
            'min_price' => $this->request->getPost('edit_inventory_min_price'),
            'sku_id' => $this->request->getPost('edit_inventory_sku_id'),
            'gst_price' => $this->request->getPost('edit_inventory_gst_price'),
            'supplier_name' => $this->request->getPost('edit_inventory_supplier_name'),
            'supplier_id' => $this->request->getPost('edit_inventory_supplier_id')
        ];

        $model = new \App\Models\InventoryModel();

        $updated = $model->update($id, $data);


        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice created successfully',
                'id' => $id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create invoice',
                'errors' => ''
            ]);
        }
    }

    public function createInventoryItem()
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
            'brand' => $this->request->getPost('inventory_inventory_brand'),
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

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create invoice',
                'errors' => ''
            ]);
        }
    }


    public function softDeleteInventoryItem()
    {

        $id = $this->request->getPost('edit_inventory_item_id');

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('inventory_items');
        $builder->where('id', $id);
        $builder->set('deleted_at', date("Y-m-d h:i"));
        $insertedId =  $builder->update();


        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice created successfully',
                'id' => $insertedId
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
