# Multiple Product Images - Implementation Guide

## Overview
This implementation adds complete multiple image management functionality to the Products table with full CRUD operations.

## What's New

### 1. **Database**
- **New Table**: `product_images` - Stores multiple images for each product
  - `id` - Image ID
  - `product_id` - Foreign key to products table
  - `image` - Image filename
  - `sort_order` - Display order (for future sorting feature)
  - `is_primary` - Flag to indicate primary/featured image (1 or 0)
  - `timestamps` - Created/updated timestamps

### 2. **Models**

#### ProductImage Model
```php
// Location: app/Models/ProductImage.php
- Relationship: belongsTo(Product::class)
- Fillable: product_id, image, sort_order, is_primary
```

#### Product Model (Updated)
Added relationships:
```php
public function images() // Get all images for a product
public function primaryImage() // Get only the primary image
```

### 3. **Controller - ProductImageController**

#### Full CRUD Methods:

**1. index(Product $product)**
- Get all images for a product
- Returns JSON array of images

**2. store(Request $request, Product $product)** - CREATE
- Upload multiple images at once
- Validates: array of images, each max 2MB
- Auto-sets first uploaded image as primary if none exists
- Returns: JSON with success message and uploaded images

**3. destroy(Product $product, ProductImage $image)** - DELETE
- Delete a specific image
- Auto-promotes another image to primary if deleted image was primary
- Deletes file from storage
- Returns: JSON success message

**4. setPrimary(Product $product, ProductImage $image)** - UPDATE
- Sets an image as primary/featured
- Removes primary flag from all other images
- Returns: JSON success message

**5. updateSortOrder(Request $request, Product $product)** - UPDATE
- Updates the display order of images
- Accepts array of image IDs with sort order
- Returns: JSON success message

**6. getImages(Product $product)** - READ
- Returns Blade view with all product images
- For admin management interface

### 4. **Routes**

```php
// Product Images Management Routes (Auth Required)
GET    /products/{product}/images                    - View all images
POST   /products/{product}/images                    - Upload images
DELETE /products/{product}/images/{image}            - Delete image
PATCH  /products/{product}/images/{image}/primary    - Set as primary
PATCH  /products/{product}/images/sort               - Update sort order
```

### 5. **Views**

#### Manage Images Page (resources/views/products/images/index.blade.php)
- Image gallery grid view
- Drag-and-drop upload area
- Quick actions on hover:
  - Set as Primary
  - Delete
- Primary image badge
- Responsive design

#### Products Index (Updated)
- Added "Images" button in action column
- Links to image management page

### 6. **Updated ProductController Methods**

**store()** - CREATE
- Saves product with thumbnail
- Stores image in product_images table as primary

**update()** - UPDATE
- Updates product details
- Updates primary image if new image provided
- Manages product_images record

**destroy()** - DELETE
- Deletes all associated product images
- Deletes image files from storage
- Cascades delete through relationships

## API Usage Examples

### Upload Multiple Images
```bash
POST /products/{productId}/images
Content-Type: multipart/form-data

Form Data:
images[]: file1.jpg
images[]: file2.png
images[]: file3.webp
```

### Get All Images
```bash
GET /products/{productId}/images
```

Response:
```json
[
  {
    "id": 1,
    "product_id": 5,
    "image": "1623417600_abc123.jpg",
    "sort_order": 0,
    "is_primary": 1,
    "created_at": "2026-06-10T10:30:00Z"
  }
]
```

### Delete Image
```bash
DELETE /products/{productId}/images/{imageId}

Response:
{
  "message": "Image deleted successfully"
}
```

### Set Primary Image
```bash
PATCH /products/{productId}/images/{imageId}/primary

Response:
{
  "message": "Primary image set successfully"
}
```

### Update Sort Order
```bash
PATCH /products/{productId}/images/sort
Content-Type: application/json

Body:
{
  "images": [
    {"id": 1, "sort_order": 0},
    {"id": 2, "sort_order": 1},
    {"id": 3, "sort_order": 2}
  ]
}

Response:
{
  "message": "Sort order updated successfully"
}
```

## File Structure
```
app/
├── Http/Controllers/
│   ├── ProductController.php (Updated)
│   └── ProductImageController.php (New)
├── Models/
│   ├── Product.php (Updated)
│   └── ProductImage.php (New)
database/migrations/
└── 2026_06_10_000000_create_product_images_table.php (New)
resources/views/products/
├── index.blade.php (Updated)
└── images/
    └── index.blade.php (New)
routes/
└── web.php (Updated)
```

## Features

✅ **Upload Multiple Images** - Upload multiple images at once  
✅ **Drag & Drop** - Drag and drop files directly  
✅ **Primary Image** - Set featured/primary image  
✅ **Delete Images** - Remove unwanted images  
✅ **Sort Order** - Organize images in preferred order  
✅ **Auto Primary** - Auto-sets first image as primary  
✅ **Auto Promotion** - Auto-promotes image if primary is deleted  
✅ **File Management** - Automatic file deletion from storage  
✅ **Cascading Delete** - Deletes all images when product deleted  
✅ **Responsive Design** - Works on all devices  
✅ **AJAX Operations** - No page reload for image operations  
✅ **Error Handling** - Proper validation and error messages

## Workflow

### Adding Product
1. Admin fills product details
2. Optionally selects thumbnail image
3. Product is created
4. Image (if provided) is stored as primary in product_images table
5. Admin can add more images via "Images" button

### Managing Images
1. Click "Images" button on product row
2. View all current images
3. Upload new images (drag & drop or browse)
4. Set any image as primary
5. Delete unwanted images
6. Changes apply immediately (AJAX)

### Deleting Product
1. Delete button removes product
2. All associated images are automatically deleted
3. Files are deleted from storage

## Installation & Migration

Run migrations:
```bash
php artisan migrate
```

This creates the `product_images` table and relationships.

## Notes
- Images stored in: `public/uploads/products/`
- Supported formats: JPG, JPEG, PNG, WEBP
- Max file size: 2MB per image
- Primary image automatically set if none exists
- Cascade delete enabled for data integrity
- All operations are AJAX-based for smooth UX
