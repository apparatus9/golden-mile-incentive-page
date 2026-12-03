<?php
/**
 * The offer set. This is the file you edit when the offers change.
 *
 * One entry per offer, in the order they appear on the page. Everything the
 * two shortcodes render comes from here, and so does the offer list handed to
 * the script, so the cards and the claim form cannot drift apart.
 *
 * 'key'       slug used in ?offer=<key> and in the card's Claim link
 * 'amount'    the figure, and only the figure - this is the card's display
 *             type, so keep it under about 24 characters
 * 'sub'       one line saying what the figure buys
 * 'facts'     two or three plain qualifiers
 * 'fine'      one array entry per paragraph of fine print
 * 'name'      how the offer is named back to the customer and in the lead email
 * 'loyalty'   true if this offer carries loyalty bonus cash or owner-only
 *             holiday incentives, which reveals the ownership questions
 * 'wide'      true runs the creative the full width of the card with the copy
 *             underneath. The December 2026 set uses the pack's 1080x1080
 *             squares in the side-column layout, so no offer carries it.
 *
 * Current set: December 2026 "Drive It Home Holiday Event", ends January 1, 2027.
 *
 * @package GoldenMileIncentives
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'      => 'durango',
		'image'    => 'offer-durango.webp',
		'width'    => 1080,
		'height'   => 1045,
		'alt'      => 'Drive It Home Holiday Event: up to $10,000 in total incentives on the 2026 Dodge Durango at Golden Mile Chrysler Dodge Jeep Ram.',
		'eyebrow'  => 'Total Incentives',
		'amount'   => 'Up to $10,000 in Total Incentives',
		'sub'      => '2026 Dodge Durango',
		'facts'    => array( 'All 2026 Durango models', 'Manufacturer discounts + bonus cash', 'Amount varies by trim' ),
		'fine'     => array(
			'Up to $10,000 in total incentives on new and previously unregistered 2026 Dodge Durango models at participating retailers in Canada until January 1, 2027, on approved credit. The amount shown is the maximum available and combines current Manufacturer Discounts, bonus cash and any applicable program incentives (and any applicable dealer contributions), which allow the dealer to sell for less. The total varies by model, trim and configuration, and not every customer or vehicle qualifies for every component. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-dodge-durango-north-york-ontario-y2026m47mo284vlp/',
		'inv_label'=> 'View Durango Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'Up to $10,000 in Total Incentives — 2026 Dodge Durango',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
	array(
		'key'      => 'compass',
		'image'    => 'offer-compass.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: up to $7,500 in total incentives on the 2026 Jeep Compass at Golden Mile Chrysler Dodge Jeep Ram.',
		'eyebrow'  => 'Total Incentives',
		'amount'   => 'Up to $7,500 in Total Incentives',
		'sub'      => '2026 Jeep Compass',
		'facts'    => array( 'All 2026 Compass models', 'Manufacturer discounts + bonus cash', 'Amount varies by trim' ),
		'fine'     => array(
			'Up to $7,500 in total incentives on new and previously unregistered 2026 Jeep Compass models at participating retailers in Canada until January 1, 2027, on approved credit. The amount shown is the maximum available and combines current Manufacturer Discounts, bonus cash and any applicable program incentives (and any applicable dealer contributions), which allow the dealer to sell for less. The total varies by model, trim and configuration, and not every customer or vehicle qualifies for every component. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-jeep-compass-north-york-ontario-y2026m16mo96vlp/',
		'inv_label'=> 'View Compass Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'Up to $7,500 in Total Incentives — 2026 Jeep Compass',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
	array(
		'key'      => 'wrangler',
		'image'    => 'offer-wrangler-rubicon.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: 0% financing for up to 84 months plus $3,500 in holiday incentives for eligible owners on the 2026 Jeep Wrangler 4-Door Rubicon 2.0L.',
		'eyebrow'  => 'Finance & Holiday Incentives',
		'amount'   => '0% for 84 Months + $3,500',
		'sub'      => '2026 Jeep Wrangler 4-Door Rubicon 2.0L',
		'facts'    => array( '4-Door Rubicon 2.0L only', '$3,500 for eligible owners', 'On approved credit' ),
		'fine'     => array(
			'Financing from 0% for up to 84 months on new and previously unregistered 2026 Jeep Wrangler 4-Door Rubicon 2.0L models, at participating retailers in Canada until January 1, 2027, on approved credit. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. All other trims and models are excluded. See dealer for complete details.',
			'$3,500 in holiday incentives is available to eligible owners only on the same 2026 Jeep Wrangler 4-Door Rubicon 2.0L models, and can be combined with the finance rate shown: you must have a Chrysler, Dodge, Jeep, Ram or FIAT® vehicle registered in your name. The amount is the maximum available, varies by configuration, and not every vehicle qualifies. Proof of ownership is required at time of purchase. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-jeep-wrangler-north-york-ontario-y2026m16mo969vlp/',
		'inv_label'=> 'View Wrangler Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => '0% Financing for 84 Months + $3,500 in Holiday Incentives for Eligible Owners — 2026 Jeep Wrangler 4-Door Rubicon 2.0L',
		'ends'     => 'January 1, 2027',
		'loyalty'  => true,
	),
	array(
		'key'      => 'grand-cherokee',
		'image'    => 'offer-grand-cherokee.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: eligible owners get up to $9,000 in holiday incentives on the 2026 Jeep Grand Cherokee 3-Row.',
		'eyebrow'  => 'Holiday Incentives',
		'amount'   => 'Eligible Owners Up to $9,000',
		'sub'      => '2026 Jeep Grand Cherokee 3-Row',
		'facts'    => array( '2026 Grand Cherokee 3-Row', 'Eligible owners only', 'Proof of ownership required' ),
		'fine'     => array(
			'Up to $9,000 in holiday incentives on new and previously unregistered 2026 Jeep Grand Cherokee 3-Row models at participating retailers in Canada until January 1, 2027. The amount shown is available to eligible owners only: you must have a Chrysler, Dodge, Jeep, Ram or FIAT® vehicle registered in your name, and proof of ownership is required at time of purchase. The total is the maximum available, varies by model, trim and configuration, and not every customer or vehicle qualifies for every component. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-jeep-grand-cherokee-north-york-ontario-y2026m16mo1376vlp/',
		'inv_label'=> 'View Grand Cherokee Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'Up to $9,000 in Holiday Incentives for Eligible Owners — 2026 Jeep Grand Cherokee 3-Row',
		'ends'     => 'January 1, 2027',
		'loyalty'  => true,
	),
	array(
		'key'      => 'cherokee',
		'image'    => 'offer-cherokee-hybrid.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: lease most all-new 2026 Jeep Cherokee Hybrid models from 1.99% for up to 24 months.',
		'eyebrow'  => 'Lease Offer',
		'amount'   => 'Lease from 1.99% for 24 Months',
		'sub'      => 'All-New 2026 Jeep Cherokee Hybrid',
		'facts'    => array( 'On most models', 'On approved credit' ),
		'fine'     => array(
			'Leasing from 1.99% for up to 24 months on most new and previously unregistered all-new 2026 Jeep Cherokee Hybrid models at participating retailers in Canada until January 1, 2027, on approved credit. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-jeep-cherokee-north-york-ontario-y2026m16mo1142vlp/',
		'inv_label'=> 'View Cherokee Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => '1.99% Lease for up to 24 Months — All-New 2026 Jeep Cherokee Hybrid',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
	array(
		'key'      => 'ram-1500',
		'image'    => 'offer-ram-1500.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: 0% financing for up to 84 months plus up to $5,000 loyalty bonus cash on the 2026 Ram 1500 Big Horn and RHO.',
		'eyebrow'  => 'Finance & Loyalty',
		'amount'   => '0% for 84 Months + Up to $5,000',
		'sub'      => '2026 Ram 1500 Big Horn & RHO',
		'facts'    => array( 'Eligible owners only', '$5,000 on RHO models', 'Proof of ownership required' ),
		'fine'     => array(
			'Financing from 0% for up to 84 months on new and previously unregistered 2026 Ram 1500 Big Horn and 2026 Ram 1500 RHO models at participating retailers in Canada until January 1, 2027, on approved credit. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
			'Loyalty Bonus Cash of up to $5,000 is available to eligible owners only ($5,000 on RHO models): you must have a Chrysler, Dodge, Jeep, Ram or FIAT® vehicle registered in your name. The amount varies by model and configuration and can be combined with the finance rate shown. Proof of ownership is required at time of purchase. Offer cannot be combined with certain other pricing programs. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-ram-1500-north-york-ontario-y2026m58mo310vlp/',
		'inv_label'=> 'View Ram 1500 Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => '0% Financing for 84 Months + Up to $5,000 Loyalty Bonus Cash — 2026 Ram 1500 Big Horn & RHO',
		'ends'     => 'January 1, 2027',
		'loyalty'  => true,
	),
	array(
		'key'      => 'ram-black-express',
		'image'    => 'offer-ram-black-express.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: the 2026 Ram 1500 Black Express Quad Cab 4x4 starting at $56,995 plus $2,000 holiday bonus cash.',
		'eyebrow'  => 'Starting Price & Bonus Cash',
		'amount'   => 'Starting at $56,995 + $2,000',
		'sub'      => '2026 Ram 1500 Black Express Quad Cab 4x4',
		'facts'    => array( 'Quad Cab 4x4 only', '$2,000 holiday bonus cash', 'Limited inventory' ),
		'fine'     => array(
			'Starting price of $56,995 applies to a new and previously unregistered 2026 Ram 1500 Black Express Quad Cab 4x4 at participating retailers in Canada until January 1, 2027. Price shown is the Manufacturer’s Suggested Retail Price and includes freight, federal A/C surcharge, applicable green levies and other fees, levies and duties (all of which may vary by region and retailer), minus current Manufacturer Discounts (and any applicable dealer contributions), which allow the dealer to sell for less. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. Dealers may sell for less. Limited inventory at participating dealers. All other trims and configurations are excluded. See dealer for complete details.',
			'$2,000 in Holiday Bonus Cash applies to the same 2026 Ram 1500 Black Express Quad Cab 4x4 models. The amount is the maximum available, varies by configuration, and not every vehicle qualifies. Offer cannot be combined with certain other pricing programs. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-ram-1500-north-york-ontario-y2026m58mo310vlp/',
		'inv_label'=> 'View Ram 1500 Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'Starting at $56,995 + $2,000 Holiday Bonus Cash — 2026 Ram 1500 Black Express Quad Cab 4x4',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
	array(
		'key'      => 'ram-hd',
		'image'    => 'offer-ram-hd.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: no-charge Cummins Turbo Diesel worth $11,000 in total value plus up to $3,500 in holiday incentives on the 2026 Ram Heavy Duty pickup.',
		'eyebrow'  => 'No-Charge Cummins',
		'amount'   => 'No-Charge Cummins Turbo Diesel',
		'sub'      => '2026 Ram Heavy Duty Pickup',
		'facts'    => array( '$11,000 total value', '+ up to $3,500 for eligible owners', 'On most pickup models' ),
		'fine'     => array(
			'No-charge Cummins® Turbo Diesel engine, an $11,000 total value, on eligible new and previously unregistered 2026 Ram Heavy Duty pickup models at participating retailers in Canada until January 1, 2027. The total value shown is the maximum available and varies by model, trim and configuration; not every vehicle qualifies. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
			'Up to $3,500 in holiday incentives is available to eligible owners only, on most 2026 Ram Heavy Duty pickup models: you must have a Chrysler, Dodge, Jeep, Ram or FIAT® vehicle registered in your name. The amount is the maximum available and varies by model and configuration. Proof of ownership is required at time of purchase. Offer cannot be combined with certain other pricing programs. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/new-ram-2500-north-york-ontario-c1m58mo549vlp/',
		'inv_label'=> 'View Ram HD Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'No-Charge Cummins Turbo Diesel ($11,000 Total Value) + Up to $3,500 in Holiday Incentives — 2026 Ram Heavy Duty Pickup',
		'ends'     => 'January 1, 2027',
		'loyalty'  => true,
	),
	array(
		'key'      => 'pacifica',
		'image'    => 'offer-pacifica.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: 0% financing for up to 36 months or lease from 3.99% for up to 36 months on the 2027 Chrysler Pacifica.',
		'eyebrow'  => 'Finance or Lease',
		'amount'   => '0% Finance or 3.99% Lease',
		'sub'      => '2027 Chrysler Pacifica',
		'facts'    => array( 'Up to 36 months either way', 'The two cannot be combined', 'On approved credit' ),
		'fine'     => array(
			'Financing from 0% for up to 36 months, or leasing from 3.99% for up to 36 months, on new and previously unregistered 2027 Chrysler Pacifica models at participating retailers in Canada until January 1, 2027, on approved credit. The finance and lease offers cannot be combined. License, registration, insurance and applicable taxes are extra and will be due at signing. Offer may be modified or terminated without notice. A deposit may be required. Dealer trade may be necessary (where applicable, but may not be available in all cases). Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2027-chrysler-pacifica-north-york-ontario-y2027m11mo901vlp/',
		'inv_label'=> 'View Pacifica Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => '0% Financing for 36 Months or Lease from 3.99% — 2027 Chrysler Pacifica',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
	array(
		'key'      => 'grand-caravan',
		'image'    => 'offer-grand-caravan.webp',
		'width'    => 1080,
		'height'   => 1080,
		'alt'      => 'Drive It Home Holiday Event: the 2027 Chrysler Grand Caravan, assembled in Canada, starting at $51,995.',
		'eyebrow'  => 'Starting Price',
		'amount'   => 'Starting at $51,995',
		'sub'      => '2027 Chrysler Grand Caravan',
		'facts'    => array( 'MSRP including freight', 'Assembled in Canada', 'Taxes and licensing extra' ),
		'fine'     => array(
			'Starting price of $51,995 applies to a new and previously unregistered 2027 Chrysler Grand Caravan at participating retailers in Canada until January 1, 2027. Price shown is the Manufacturer’s Suggested Retail Price and includes freight, federal A/C surcharge, applicable green levies and other fees, levies and duties (all of which may vary by region and retailer), minus current Manufacturer Discounts (and any applicable dealer contributions), which allow the dealer to sell for less. License, registration, insurance and applicable taxes are extra and will be due at signing. Features listed are available on specific trims and may not be standard on the model shown at the starting price. Vehicles are assembled in Canada using international parts. Offer may be modified or terminated without notice. Dealers may sell for less. See dealer for complete details.',
		),
		'cta'      => 'Claim This Offer',
		'inv_path' => '/inventory/2026-chrysler-grand-caravan-north-york-ontario-y2026m11mo771vlp/',
		'inv_label'=> 'View Grand Caravan Inventory',
		'expiry'   => 'Offer ends January 1, 2027',
		'name'     => 'Starting at $51,995 — 2027 Chrysler Grand Caravan',
		'ends'     => 'January 1, 2027',
		'loyalty'  => false,
	),
);
