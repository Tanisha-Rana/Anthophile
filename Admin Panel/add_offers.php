<?php include_once('header.php'); ?>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #f4f9f4;
    }
    .form-container {
        width: 60%;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    .form-title {
        font-size: 26px;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        color: #2e7d32;
    }
</style>

<div class="form-container">
    <h2 class="form-title">Add New Offer</h2>

    <form action="" method="post" enctype="multipart/form-data">

        <div class="form-group mb-3">
            <label><b>Offer Title</b></label>
            <input type="text" name="title" class="form-control" placeholder="Enter offer title" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Description</b></label>
            <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
        </div>

        <div class="form-group mb-3">
            <label><b>Discount (%)</b></label>
            <input type="number" name="discount_percent" class="form-control" placeholder="Enter discount %" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Start Date</b></label>
            <input type="date" name="start_date" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><b>End Date</b></label>
            <input type="date" name="end_date" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Offer Image</b></label>
            <input type="file" name="offer_image" class="form-control" required>
        </div>

        <div class="form-group mb-4">
            <label><b>Status</b></label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn btn-success w-100">
            Add Offer
        </button>
    </form>
</div>

