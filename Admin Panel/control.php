<?php

include_once('../Anthophile/model.php');  // step 1 model load

class control extends model
{  //  step 2 model class extends in control for functionalites use

	function __construct()
	{

		model::__construct();	  // step 3 call model __construct
		session_start();
		if (!isset($_SERVER['PATH_INFO'])) {
			$url = "/";
		} else {
			$url = $_SERVER['PATH_INFO'];
		}


		switch ($url) {



			case '/':
				include('login.php');
				break;

			case '/index':
				include_once('index.php');
				break;



			case '/add_asso':

				if (isset($_REQUEST['add_accessory'])) {
					$category_id = $_POST['category_id'];

					$name = $_REQUEST['name'];

					$price = $_REQUEST['price'];
					$description = $_REQUEST['description'];
					$quantity = $_REQUEST['quantity'];

					$accessory_image = $_FILES['accessory_image']['name'];
					if ($_FILES['accessory_image']['size'] > 0) {
						$path = "assets/images/accessories/" . $accessory_image;  // path where we upload img
						$dup_file1 = $_FILES['accessory_image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1, $path); // move dupl image in path
					}

					$status = $_REQUEST['status'];

					$arr = [
						'category_id' => $category_id, // 👈 REQUIRED
						'name' => $name,
						'price' => $price,
						'description' => $description,
						'quantity' => $quantity,
						'accessory_image' => $accessory_image,
						'status' => 1
					];
					$run = $this->insert('accessories', $arr);
					if ($run) {
						echo "<script>
						alert('Add Accessories Success');
						window.location='add_asso';
						</script>";
					} else {
						echo "NOT Success";
					}
				}
				include_once('add_asso.php');
				break;

			case '/add_offers':

				if (isset($_REQUEST['submit'])) {
					$title = $_REQUEST['title'];
					$description = $_REQUEST['description'];
					$discount_percent = $_REQUEST['discount_percent'];
					$start_date = $_REQUEST['start_date'];
					$end_date = $_REQUEST['end_date'];
					$img = $_FILES['offer_image']['name'];
					if ($_FILES['offer_image']['size'] > 0) {
						$path = "assets/images/offers/" . $img;  // path where we upload img
						$dup_file1 = $_FILES['offer_image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1, $path); // move dupl image in path
					}

					$status = $_REQUEST['status'];

					$arr = array("title" => $title, "description" => $description, "discount_percent" => $discount_percent, "start_date" => $start_date, "end_date" => $end_date, "offer_image" => $img, "status" => $status);
					$run = $this->insert('offers', $arr);
					if ($run) {
						echo "<script>
						alert('Add Offer Success');
						window.location='add_offers';
						</script>";
					} else {
						echo "NOT Success";
					}
				}
				include_once('add_offers.php');
				break;

			case '/add_categories':

				if (isset($_REQUEST['submit'])) {
					$category_name = $_REQUEST['category_name'];
					$status = $_REQUEST['status'];
					$created_at = $_REQUEST['created_at'];

					$arr = array("category_name" => $category_name, "status" => $status, "created_at" => $created_at);

					$run = $this->insert('categories', $arr);
					if ($run) {
						echo "<script>
						alert('Add categories Success');
						window.location='add_categories';
						</script>";
					} else {
						echo "NOT Success";
					}

				}

				include_once('add_categories.php');

				break;

			case '/add_fertilizer':

				if (isset($_REQUEST['submit'])) {
					$fertilizer_id = $_REQUEST['fertilizer_id'];
					$category_id = $_REQUEST['category_id'];
					$name = $_REQUEST['name'];
					$price = $_REQUEST['price'];
					$description = $_REQUEST['description'];
					$quantity = $_REQUEST['quantity'];

					$fertilizer_image = $_FILES['fertilizer_image']['name'];
					if ($_FILES['fertilizer_image']['size'] > 0) {
						$path = "assets/images/fertilizer/" . $fertilizer_image;  // path where we upload img
						$dup_file1 = $_FILES['fertilizer_image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1, $path); // move dupl image in path
					}

					$status = $_REQUEST['status'];

					$arr = array("fertilizer_id" => $fertilizer_id, "category_id" => $category_id, "name" => $name, "price" => $price, "description" => $description, "quantity" => $quantity, "fertilizer_image" => $fertilizer_image, "status" => $status);
					$run = $this->insert('fertilizers', $arr);
					if ($run) {
						echo "<script>
						alert('Add Fertilizer Success');
						window.location='add_fertilizer';
						</script>";
					} else {
						echo "NOT Success";
					}
				}
				include_once('add_fertilizer.php');
				break;
			case '/add_gifts':
				if (isset($_REQUEST['submit'])) {
					$gift_id = $_REQUEST['gift_id'];
					$category_id = $_REQUEST['category_id'];
					$name = $_REQUEST['name'];
					$description = $_REQUEST['description'];
					$price = $_REQUEST['price'];
					$quantity = $_REQUEST['quantity'];

					// image upload
					$gift_image = $_FILES['gift_image']['name'];

					if ($_FILES['gift_image']['size'] > 0) {
						$path = "assets/images/gifts/" . $gift_image;   // upload folder
						$tmp_file = $_FILES['gift_image']['tmp_name'];  // duplicate file
						move_uploaded_file($tmp_file, $path);           // move uploaded image
					}

					$status = $_REQUEST['status'];
					$created_at = $_REQUEST['created_at'];

					// insert array
					$arr = array(
						"gift_id" => $gift_id,
						"category_id" => $category_id,
						"name" => $name,
						"description" => $description,
						"price" => $price,
						"quantity" => $quantity,
						"gift_image" => $gift_image,
						"status" => $status,
						"created_at" => $created_at
					);

					// insert into database
					$run = $this->insert('gifts', $arr);

					if ($run)
						echo "success";
					else
						echo "not success";
				}



				include_once('add_gifts.php');
				break;

				
			case '/add_planters':
				if (isset($_REQUEST['submit'])) {
					$planter_id = $_REQUEST['planter_id'];
					$category_id = $_REQUEST['category_id'];
					$name = $_REQUEST['name'];
					$description = $_REQUEST['description'];
					$price = $_REQUEST['price'];
					$quantity = $_REQUEST['quantity'];

					// image upload
					$planter_image = $_FILES['planter_image']['name'];

					if ($_FILES['planter_image']['size'] > 0) {
						$path = "assets/images/planters/" . $planter_image; // upload folder
						$tmp_file = $_FILES['planter_image']['tmp_name'];
						move_uploaded_file($tmp_file, $path);
					}

					$status = $_REQUEST['status'];
					$created_at = $_REQUEST['created_at'];

					// array for insert
					$arr = array(
						"planter_id" => $planter_id,
						"category_id" => $category_id,
						"name" => $name,
						"description" => $description,
						"price" => $price,
						"quantity" => $quantity,
						"planter_image" => $planter_image,
						"status" => $status,
						"created_at" => $created_at
					);

					// insert query
					$run = $this->insert('planters', $arr);

					if ($run)
						echo "success";
					else
						echo "not success";
				}

				include_once('add_planters.php');


				break;

			case '/add_plants':

				if (isset($_REQUEST['submit'])) {
					$plant_id = $_REQUEST['plant_id'];
					$category_id = $_REQUEST['category_id'];
					$name = $_REQUEST['name'];
					$description = $_REQUEST['description'];
					$price = $_REQUEST['price'];
					$quantity = $_REQUEST['quantity'];

					// image upload
					$plant_image = $_FILES['plant_image']['name'];

					if ($_FILES['plant_image']['size'] > 0) {
						$path = "assets/images/plants/" . $plant_image;   // upload folder
						$tmp_file = $_FILES['plant_image']['tmp_name'];   // duplicate file
						move_uploaded_file($tmp_file, $path);             // move image
					}

					$status = $_REQUEST['status'];
					$created_at = $_REQUEST['created_at'];

					// insert array
					$arr = array(
						"plant_id" => $plant_id,
						"category_id" => $category_id,
						"name" => $name,
						"description" => $description,
						"price" => $price,
						"quantity" => $quantity,
						"plant_image" => $plant_image,
						"status" => $status,
						"created_at" => $created_at
					);

					// Insert into database
					$run = $this->insert('plants', $arr);

					if ($run)
						echo "success";
					else
						echo "not success";
				}


				include_once('add_plants.php');
				break;




			case '/add_seeds':
				if (isset($_REQUEST['submit'])) {
					$category_id = $_REQUEST['category_id'];
					$name = $_REQUEST['name'];
					$description = $_REQUEST['description'];
					$price = $_REQUEST['price'];
					$quantity = $_REQUEST['quantity'];

					// image upload
					$seed_image = $_FILES['seed_image']['name'];

					if ($_FILES['seed_image']['size'] > 0) {
						$path = "assets/images/seeds/" . $seed_image;   // upload folder
						$tmp_file = $_FILES['seed_image']['tmp_name'];   // duplicate file
						move_uploaded_file($tmp_file, $path);             // move image
					}

					$status = $_REQUEST['status'];

					// insert array
					$arr = array(
						"category_id" => $category_id,
						"name" => $name,
						"description" => $description,
						"price" => $price,
						"quantity" => $quantity,
						"seed_image" => $seed_image,
						"status" => $status
					);

					// Insert into database
					$run = $this->insert('seeds', $arr);

					if ($run)
						echo "success";
					else
						echo "not success";
				}
				include_once('add_Seeds.php');
				break;



			case '/add_to_cart':

				if (isset($_REQUEST['add_to_cart'])) {

					$plant_id = $_REQUEST['plant_id'];
					$customer_id = $_SESSION['customer_id'];

					// check if plant already in cart
					$where = array(
						"plant_id" => $plant_id,
						"customer_id" => $customer_id
					);

					$res = $this->select_where('cart', $where);

					if ($res && $res->num_rows > 0) {
						echo "<script>
				alert('Plant already in cart');
				window.location='index';
			  </script>";
						exit;
					}

					// insert into cart
					$arr = array(
						"plant_id" => $plant_id,
						"customer_id" => $customer_id,
						"quantity" => 1
					);

					$insert = $this->insert('cart', $arr);

					if ($insert) {
						echo "<script>
				alert('Plant added to cart');
				window.location='index';
			  </script>";
					} else {
						echo "<script>
				alert('Failed to add plant to cart');
				window.location='index';
			  </script>";
					}
				}

				break;




			case '/login':
				if (isset($_SESSION['admin_id'])) {
					echo "<script>
		window.location='index';	
		</script>";
				} else {



					if (isset($_POST['admin_login'])) {

						$email = $_POST['email'];
						$password = $_POST['password'];

						$where = array(
							"email" => $email,
							"password" => $password
						);

						$res = $this->select_where('admin', $where);

						if ($res && $res->num_rows == 1) {

							$fetch = $res->fetch_object();

							$_SESSION['admin_id'] = $fetch->admin_id;
							$_SESSION['full_name'] = $fetch->full_name;

							echo "<script>
                    alert('Login Success');
                    window.location='index';
                  </script>";

						} else {
							echo "<script>alert('Invalid Email or Password');</script>";
						}
					}
				}

				include_once('login.php');
				break;



			case '/admin_logout':

				session_start();

				unset($_SESSION['admin_id']);
				unset($_SESSION['full_name']);

				session_destroy();

				echo "<script>
        alert('Logout Success');
        window.location='login';
    </script>";
				break;





			case '/manage_asso':
				$mng_assoo = $this->select('accessories');

				include_once('manage_asso.php');
				break;


			case '/manage_offers':
				$mng_offers = $this->select('offers');
				include_once('manage_offers.php');
				break;

			case '/manage_cart':
				$mng_cart = $this->select('cart');
				include_once('manage_cart.php');
				break;
			case '/manage_categories':
				$mng_cate = $this->select('categories');

				include_once('manage_categories.php');

				break;
			case '/manage_contactus':
				$mng_contactus = $this->select('contact_queries');
				include_once('manage_contactus.php');
				break;
			case '/manage_customer':
				$mng_customer = $this->select('customers');
				include_once('manage_customer.php');
				break;
			case '/manage_favourite':
				$mng_frtv = $this->select('favourites');
				include_once('manage_favourite.php');
				break;
			case '/manage_feedback':
				$mng_feedback = $this->select('feedback');
				include_once('manage_feedback.php');
				break;
			case '/manage_fertilizer':
				$mng_fertilizer = $this->select('fertilizers');
				include_once('manage_fertilizer.php');
				break;
			case '/manage_gifts':
				$mng_gifts = $this->select('gifts');
				include_once('manage_gifts.php');
				break;
			case '/manage_planters':
				$mng_planters = $this->select('planters');
				include_once('manage_planters.php');
				break;
			case '/manage_plants':
				$mng_plants = $this->select('plants');
				include_once('manage_plants.php');
				break;
			case '/manage_seeds':
				$mng_seeds = $this->select('seeds');
				include_once('manage_seeds.php');
				break;
			case '/delete':
				if (isset($_REQUEST['del_cate'])) {
					$category_id = $_REQUEST['del_cate'];
					$where = array("category_id" => $category_id);
					$res = $this->delete('categories', $where);
					if ($res) {
						echo "<script>
						alert('categories Delete Success');
						window.location='manage_categories';
						</script>";
					}

				}

				if (isset($_REQUEST['del_cust'])) {

					$customer_id = $_REQUEST['del_cust'];
					$where = array("customer_id" => $customer_id);


					$res = $this->delete('customers', $where);
					if ($res) {


						echo "<script>
						alert('Customers Delete Success');
						window.location='manage_customer';
						</script>";
					}
				}

				if (isset($_REQUEST['del_contact'])) {
					$query_id = $_REQUEST['del_contact'];
					$where = array("query_id" => $query_id);

					//get delete image after delete


					$res = $this->delete('contact_queries', $where);
					if ($res) {


						echo "<script>
						alert('Contact Queries Delete Success');
						window.location='manage_contactus';
						</script>";
					}
				}

				if (isset($_REQUEST['del_feed'])) {
					$feedback_id = $_REQUEST['del_feed'];
					$where = array("feedback_id" => $feedback_id);

					//get delete image after delete
					$res = $this->delete('feedback', $where);
					if ($res) {


						echo "<script>
						alert('Feedback Delete Success');
						window.location='manage_feedback';
						</script>";
					}



				}





				if (isset($_REQUEST['del_fert'])) {

					$fertilizer_id = $_REQUEST['del_fert'];
					$where = array("fertilizer_id" => $fertilizer_id);

					//get delete image after delete
					$res = $this->select_where('fertilizers', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->fertilizer_image;

					$res = $this->delete('fertilizers', $where);
					if ($res) {

						unlink('assets/images/fertilizer/' . $del_img);
						echo "<script>
						alert('Fertilizer Delete Success');
						window.location='manage_fertilizer';
						</script>";
					}
				}




				if (isset($_REQUEST['del_gift'])) {

					$gift_id = $_REQUEST['del_gift'];
					$where = array("gift_id" => $gift_id);

					//get delete image after delete
					$res = $this->select_where('gifts', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->gift_image;

					$res = $this->delete('gifts', $where);
					if ($res) {

						unlink('assets/images/gifts' . $del_img);
						echo "<script>
						alert('Gift Delete Success');
						window.location='manage_gifts';
						</script>";
					}
				}



				if (isset($_REQUEST['del_offer'])) {

					$offer_id = $_REQUEST['del_offer'];
					$where = array("offer_id" => $offer_id);


					//get delete image after delete
					$res = $this->select_where('offers', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->gift_image;

					$res = $this->delete('offers', $where);
					if ($res) {

						unlink('assets/images/offers' . $del_img);
						echo "<script>
						alert('Offer Delete Success');
						window.location='manage_offers';
						</script>";
					}
				}


				if (isset($_REQUEST['del_seed'])) {

					$seed_id = $_REQUEST['del_seed'];
					$where = array("seed_id" => $seed_id);


					//get delete image after delete
					$res = $this->select_where('seeds', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->gift_image;

					$res = $this->delete('seeds', $where);
					if ($res) {

						unlink('assets/images/seeds' . $del_img);
						echo "<script>
						alert('Offer Delete Success');
						window.location='manage_seeds';
						</script>";
					}
				}

				if (isset($_REQUEST['del_planter'])) {

					$planter_id = $_REQUEST['del_planter'];
					$where = array("planter_id" => $planter_id);

					//get delete image after delete
					$res = $this->select_where('planters', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->planter_image;

					$res = $this->delete('planters', $where);
					if ($res) {

						unlink('assets\images\gifts' . $del_img);
						echo "<script>
						alert('Planters Delete Success');
						window.location='manage_planters';
						</script>";
					}
				}


				if (isset($_REQUEST['del_plant'])) {

					$plant_id = $_REQUEST['del_plant'];
					$where = array("plant_id" => $plant_id);

					//get delete image after delete
					$res = $this->select_where('plants', $where);
					$fetch = $res->fetch_object();
					$del_img = $fetch->planter_image;


					$res = $this->delete('plants', $where);
					if ($res) {

						unlink('assets\images\plants' . $del_img);
						echo "<script>
						alert('Planters Delete Success');
						window.location='manage_plants';
						</script>";
					}
				}
				break;


	


			case '/edit_categories':

				if (isset($_GET['edit_cate'])) {

					$category_id = $_GET['edit_cate'];
					$where = array("category_id" => $category_id);

					$res = $this->select_where('categories', $where);
					$fetch = $res->fetch_object();

					if (isset($_POST['Update'])) {

						$category_name = $_POST['category_name'];
						$status = $_POST['status'];
						$created_at = $_POST['created_at'];


						$data = array(
							"category_name" => $_POST['category_name'],

							"status" => $_POST['status'],
							"created_at" => $_POST['created_at']
						);

						$res = $this->update('categories', $data, $where);

						if ($res) {
							echo "<script>
                                    alert('Product Updated Successfully');
                                    window.location='manage_categories';
                                  </script>";
						}
					}
				}

				include_once('edit_categories.php');
				break;
case '/edit_asso':

    if (isset($_REQUEST['edit_aso'])) {

        $accessory_id = $_REQUEST['edit_aso'];
        $where = array('accessory_id' => $accessory_id);

        // fetch record
        $res = $this->select_where('accessories', $where);
        $fetch = $res->fetch_object();

        if (isset($_REQUEST['Update'])) {

            $category_id = $_REQUEST['category_id'];
            $name = $_REQUEST['name'];
            $description = $_REQUEST['description'];
            $price = $_REQUEST['price'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            /* IMAGE UPDATE */
            if ($_FILES['accessory_image']['size'] > 0) {

                $accessory_image = $_FILES['accessory_image']['name'];
                $path = "assets/images/accessories/" . $accessory_image;
                move_uploaded_file($_FILES['accessory_image']['tmp_name'], $path);

                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status,
                    "accessory_image" => $accessory_image
                );

                $res = $this->update('accessories', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Accessory Updated Successfully');
                        window.location='manage_asso';
                    </script>";
                }

            } else {

                /* WITHOUT IMAGE */
                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('accessories', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Accessory Updated Successfully');
                        window.location='manage_asso';
                    </script>";
                }
            }
        }
    }

    include_once('edit_asso.php');
    break;
case '/edit_seeds':

    if (isset($_REQUEST['edit_seed'])) {

        $seed_id = $_REQUEST['edit_seed'];
        $where = array('seed_id' => $seed_id);

        // fetch seed record
        $res = $this->select_where('seeds', $where);
        $fetch = $res->fetch_object();

        $old_image = $fetch->seed_image;

        if (isset($_REQUEST['Update'])) {

            $category_id = $_REQUEST['category_id'];
            $name = $_REQUEST['name'];
            $description = $_REQUEST['description'];
            $price = $_REQUEST['price'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            /* IMAGE UPDATE */
            if ($_FILES['seed_image']['size'] > 0) {

                $seed_image = $_FILES['seed_image']['name'];
                $path = "assets/images/seeds/" . $seed_image;
                move_uploaded_file($_FILES['seed_image']['tmp_name'], $path);

                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status,
                    "seed_image" => $seed_image
                );

                $res = $this->update('seeds', $arr, $where);

                if ($res) {
                    unlink('assets/images/seeds/' . $old_image);
                    echo "<script>
                        alert('Seed Updated Successfully');
                        window.location='manage_seeds';
                    </script>";
                }

            } else {

                /* WITHOUT IMAGE */
                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('seeds', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Seed Updated Successfully');
                        window.location='manage_seeds';
                    </script>";
                }
            }
        }
    }

    include_once('edit_seeds.php');
    break;
case '/edit_offers':

    if (isset($_REQUEST['edit_offer'])) {

        $offer_id = $_REQUEST['edit_offer'];
        $where = array('offer_id' => $offer_id);

        // fetch offer data
        $res = $this->select_where('offers', $where);
        $fetch = $res->fetch_object();

        $old_image = $fetch->offer_image;

        if (isset($_REQUEST['Update'])) {

            $title = $_REQUEST['title'];
            $description = $_REQUEST['description'];
            $discount_percent = $_REQUEST['discount_percent'];
            $start_date = $_REQUEST['start_date'];
            $end_date = $_REQUEST['end_date'];
            $status = $_REQUEST['status'];

            /* IMAGE UPDATE */
            if ($_FILES['offer_image']['size'] > 0) {

                $offer_image = $_FILES['offer_image']['name'];
                $path = "assets/images/offers/" . $offer_image;
                move_uploaded_file($_FILES['offer_image']['tmp_name'], $path);

                $arr = array(
                    "title" => $title,
                    "description" => $description,
                    "discount_percent" => $discount_percent,
                    "start_date" => $start_date,
                    "end_date" => $end_date,
                    "status" => $status,
                    "offer_image" => $offer_image
                );

                $res = $this->update('offers', $arr, $where);

                if ($res) {
                    unlink('assets/images/offers/' . $old_image);
                    echo "<script>
                        alert('Offer Updated Successfully');
                        window.location='manage_offers';
                    </script>";
                }

            } else {

                /* WITHOUT IMAGE */
                $arr = array(
                    "title" => $title,
                    "description" => $description,
                    "discount_percent" => $discount_percent,
                    "start_date" => $start_date,
                    "end_date" => $end_date,
                    "status" => $status
                );

                $res = $this->update('offers', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Offer Updated Successfully');
                        window.location='manage_offers';
                    </script>";
                }
            }
        }
    }

    include_once('edit_offers.php');
    break;
case '/edit_fertilizer':

    if (isset($_REQUEST['edit_fer'])) {

        $fertilizer_id = $_REQUEST['edit_fer'];
        $where = array('fertilizer_id' => $fertilizer_id);

        // fetch fertilizer data
        $res = $this->select_where('fertilizers', $where);
        $fetch = $res->fetch_object();

        $old_image = $fetch->fertilizer_image;

        if (isset($_REQUEST['Update'])) {

            $category_id = $_REQUEST['category_id'];
            $name = $_REQUEST['name'];
            $price = $_REQUEST['price'];
            $description = $_REQUEST['description'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            /* IMAGE UPDATE */
            if ($_FILES['fertilizer_image']['size'] > 0) {

                $fertilizer_image = $_FILES['fertilizer_image']['name'];
                $path = "assets/images/fertilizer/" . $fertilizer_image;
                move_uploaded_file($_FILES['fertilizer_image']['tmp_name'], $path);

                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "price" => $price,
                    "description" => $description,
                    "quantity" => $quantity,
                    "status" => $status,
                    "fertilizer_image" => $fertilizer_image
                );

                $res = $this->update('fertilizers', $arr, $where);

                if ($res) {
                    unlink('assets/images/fertilizer/' . $old_image);
                    echo "<script>
                        alert('Fertilizer Updated Successfully');
                        window.location='manage_fertilizer';
                    </script>";
                }

            } else {

                /* WITHOUT IMAGE */
                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "price" => $price,
                    "description" => $description,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('fertilizers', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Fertilizer Updated Successfully');
                        window.location='manage_fertilizer';
                    </script>";
                }
            }
        }
    }

    include_once('edit_fertilizer.php');
    break;

case '/edit_gifts':

    if (isset($_REQUEST['edit_gift'])) {

        $gift_id = $_REQUEST['edit_gift'];
        $where = array('gift_id' => $gift_id);

        $res = $this->select_where('gifts', $where);
        $fetch = $res->fetch_object();

        $old_image = $fetch->gift_image;

        if (isset($_REQUEST['update'])) {

            $category_id = $_REQUEST['category_id'];
            $name = $_REQUEST['name'];
            $description = $_REQUEST['description'];
            $price = $_REQUEST['price'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            // ✅ IMAGE UPDATE
            if ($_FILES['gift_image']['size'] > 0) {

                $gift_image = $_FILES['gift_image']['name'];
                $path = "assets/images/gifts/" . $gift_image;
                $tmp = $_FILES['gift_image']['tmp_name'];
                move_uploaded_file($tmp, $path);

                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status,
                    "gift_image" => $gift_image
                );

                $res = $this->update('gifts', $arr, $where);

                if ($res) {
                    unlink('assets/images/gifts/' . $old_image);
                    echo "<script>
                        alert('Update Success');
                        window.location='manage_gifts';
                    </script>";
                }

            } else {

                // ❌ image change nahi hui
                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('gifts', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Update Success');
                        window.location='manage_gifts';
                    </script>";
                }
            }
        }
    }

    include_once('edit_gifts.php');
    break;

case '/edit_planters':

    if (isset($_REQUEST['edit_planters'])) {

        $planter_id = $_REQUEST['edit_planters'];
        $where = array('planter_id' => $planter_id);

        $res = $this->select_where('planters', $where);
        $fetch = $res->fetch_object();

        $old_image = $fetch->planter_image;

        if (isset($_REQUEST['update'])) {

            $category_id = $_REQUEST['category_id'];
            $name = $_REQUEST['name'];
            $description = $_REQUEST['description'];
            $price = $_REQUEST['price'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            /* ✅ IMAGE UPDATE */
            if ($_FILES['planter_image']['size'] > 0) {

                $planter_image = $_FILES['planter_image']['name'];
                $path = "assets/images/planters/" . $planter_image;
                $tmp = $_FILES['planter_image']['tmp_name'];
                move_uploaded_file($tmp, $path);

                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status,
                    "planter_image" => $planter_image
                );

                $res = $this->update('planters', $arr, $where);

                if ($res) {
                    unlink('assets/images/planters/' . $old_image);
                    echo "<script>
                        alert('Update Success');
                        window.location='manage_planters';
                    </script>";
                }

            } else {

                /* ❌ IMAGE CHANGE NAHI HUI */
                $arr = array(
                    "category_id" => $category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('planters', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Update Success');
                        window.location='manage_planters';
                    </script>";
                }
            }
        }
    }

    include_once('edit_planters.php');
    break;
case '/edit_plant':

    if (isset($_REQUEST['edit'])) {

        $plant_id = $_REQUEST['edit'];
        $where = array('plant_id' => $plant_id);

        // fetch plant record
        $res = $this->select_where('plants', $where);
        $fetch = $res->fetch_object();

        // old image
        $old_image = $fetch->plant_image;

        if (isset($_REQUEST['update'])) {

            $category_id = $_REQUEST['category_id'];
            $plant_category_id = $_REQUEST['plant_category_id'];
            $name = $_REQUEST['name'];
            $description = $_REQUEST['description'];
            $price = $_REQUEST['price'];
            $quantity = $_REQUEST['quantity'];
            $status = $_REQUEST['status'];

            // IMAGE UPDATE
            if ($_FILES['plant_image']['size'] > 0) {

                $plant_image = $_FILES['plant_image']['name'];
                $path = "assets/images/plants/" . $plant_image;
                move_uploaded_file($_FILES['plant_image']['tmp_name'], $path);

                $arr = array(
                    "category_id" => $category_id,
                    "plant_category_id" => $plant_category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status,
                    "plant_image" => $plant_image
                );

                $res = $this->update('plants', $arr, $where);

                if ($res) {
                    unlink('assets/images/plants/' . $old_image);
                    echo "<script>
                        alert('Plant Updated Successfully');
                        window.location='manage_plants';
                    </script>";
                }

            } else {

                // WITHOUT IMAGE
                $arr = array(
                    "category_id" => $category_id,
                    "plant_category_id" => $plant_category_id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "quantity" => $quantity,
                    "status" => $status
                );

                $res = $this->update('plants', $arr, $where);

                if ($res) {
                    echo "<script>
                        alert('Plant Updated Successfully');
                        window.location='manage_plants';
                    </script>";
                }
            }
        }
    }

    include_once('edit_plants.php');
    break;



		}
	}
}
$obj = new control;

?>