<?php

namespace App;

class Constants
{
    const ACTIVE_STATES = [3965, 3943, 3927];
    const ACTIVE_COUNTRIES = [231];
    const CITIES = [
        "Barrington",
        "Bristol",
        "Burrillville",
        "Central Falls",
        "Charlestown",
        "Coventry",
        "Cranston",
        "Cumberland",
        "East Greenwich",
        "East Providence",
        "Glocester",
        "Hopkinton",
        "Johnston",
        "Lincoln",
        "Middletown",
        "Narragansett",
        "Newport",
        "North Kingstown",
        "North Providence",
        "North Smithfield",
        "Pawtucket",
        "Providence",
        "Portsmouth",
        "Richmond",
        "Scituate",
        "Smithfield",
        "South Kingstown",
        "Tiverton",
        "Warren",
        "Warwick",
        "West Warwick",
        "Westerly",
        "Woonsocket"
    ];

    // Street Types
    const STREET_TYPES = [
        "Avenue",
        "Beach",
        "Bend",
        "Boulevard",
        "Circle",
        "Court",
        "Cove",
        "Crossing",
        "Drive",
        "Green",
        "High",
        "Hill",
        "Lane",
        "Meadow",
        "Parkway",
        "Passage",
        "Path",
        "Pike",
        "Place",
        "Point",
        "Ridge",
        "River",
        "Road",
        "Row",
        "Run",
        "Shore",
        "Shores",
        "Square",
        "Street",
        "Terrace",
        "Trail",
        "Turnpike",
        "View",
        "Way",
        "Wharf"
    ];

    const PROF_CATEGORY = [
        'contractors'        => 'Contractors',
        'inspectors'         => 'Home Inspectors',
        'agents'             => 'Insurance Agents',
        'photographers'      => 'Photography',
        'brokers'            => 'Mortgage Lender',
        'moving'             => 'Moving',
        'attorneys'          => 'Real Estate Attorney',
        'real-estate-agents' => 'Real Estate Agents',
        'videographers'      => 'videographers'
    ];

    const HEATING_TYPE = [
        "Baseboard"        => "Baseboard",
        "Forced Air"       => "Forced Air",
        "Forced Water"     => "Forced Water",
        "Radiant"          => "Radiant",
        "Steam"            => "Steam"
    ];

    // Client ask us to remove some items, So added here as backup
    // const HEATING_TYPE = [
    //     "No Heat"          => "No Heat",
    //     "Baseboard"        => "Baseboard",
    //     "Central Heat"     => "Central Heat",
    //     "Steam"            => "Steam",
    //     "Forced Air"       => "Forced Air",
    //     "Forced Water"     => "Forced Water",
    //     "Gas on Gas"       => "Gas on Gas",
    //     "Geothermal"       => "Geothermal",
    //     "Heat Pump"        => "Heat Pump",
    //     "Hydro-Air"        => "Hydro-Air",
    //     "Other Heat"       => "Other Heat",
    //     "Partially Heated" => "Partially Heated",
    //     "Radiant Heat"     => "Radiant Heat"
    // ];

    const HEATING_FUEL = [
        "none"     => "None",
        "coal"     => "Coal",
        "electric" => "Electric",
        "gas"      => "Gas",
        // "bottle"   => "Bottle Gas",
        "kerosene" => "Kerosene",
        "oil"      => "Oil",
        'propane'  => 'Propane',
        'pellet_stove' => 'Pellet Stove',
        "solar"    => "Solar",
        "wood"     => "Wood",
        "other"    => "Other Fuel"
    ];

    const COOLING_TYPE = [
        "none"       => "None",
        // "fan"        => "Attic Fan",
        "central"    => "Central Air",
        // "ductless"   => "Ductless AC",
        // "heat"       => "Heat Pump",
        // "individual" => "Individual Unit",
        "wall"       => "Wall Unit",
        // "whole"      => "Whole Hse Fan",
        "window"     => "Window Unit",
        "other"      => "Other"
    ];

    const HOT_WATER_FUEL = [
        "None"     => "None",
        // "Common"   => "Common",
        "Electric" => "Electric",
        "Gas"      => "Gas",
        "In Fee"   => "In Fee",
        "Oil"      => "Oil",
        // "Rented"   => "Rented",
        "Solar"    => "Solar"
    ];

    const GARAGE_TYPE = [
        "none"     => "None",
        "attached" => "Attached",
        "carport"  => "Carport",
        "detached" => "Detached",
        // "integral" => "Integral",
    ];

    const BASEMENT_TYPE = [
        "none"      => "None",
        "crawl"     => "Crawl Space",
        "full"      => "Full",
        "partially" => "Partially Finished",
        "finished"  => "Finished",
    ];

    const BASEMENT_ACCESS = [
        "bulkhead" => "Bulkhead",
        "intext"   => "Interior and Exterior",
        "int"      => "Interior Only",
        "walkout"  => "Walkout"
    ];

    const FINISHED_FLOOR = [
        "ceramic"  => "Ceramic",
        "hardwood" => "Hardwood",
        "laminate" => "Laminate",
        "marble"   => "Marble",
        "other"    => "Other",
        "parquet"  => "Parquet",
        "particle" => "Particle Board",
        "pine"     => "Pine",
        "plywood"  => "Plywood",
        "vinyl"    => "Vinyl",
        "wall"     => "Wall to Wall Carpet"
    ];

    const APPLIANCES = [
        'owned'      => 'Alarm Owned',
        'rental'     => 'Alarm Rented',
        'grill'      => 'Barbecue Grill',
        // 'cable'      => 'Cable TV',
        'ceilingfan' => 'Ceiling Fan',
        // 'antenna'    => 'Central Antenna',
        'vacuum'     => 'Central Vacuum',
        // 'coal'       => 'Coal Stove',
        // 'compressor' => 'Compressor',
        'dish'       => 'Dishwasher',
        'dryer'      => 'Dryer',
        'elevator'   => 'Elevator',
        'exhaust'    => 'Exhaust Fan',
        // 'freight'    => 'Freight Elevator',
        // 'furniture'  => 'Furniture',
        'disposal'   => 'Garbage Disposal',
        // 'grease'     => 'Grease Pit',
        'hood'       => 'Hood',
        'hottub'     => 'Hot Tub',
        // 'hydraulic'  => 'Hydraulic Lift',
        'intercom'   => 'Intercom',
        'microwave'  => 'Microwave',
        'oven'       => 'Oven/Range',
        'pellet'     => 'Pellet Stove',
        'fridge'     => 'Refrigerator',
        'sat'        => 'Satellite Dish',
        'sauna'      => 'Sauna',
        'trash'      => 'Trash Compactor',
        // 'tvantenna'  => 'TV Antenna',
        'washer'     => 'Washer',
        'whirlpool'  => 'Whirlpool',
        'woodstove'  => 'Wood Stove'
    ];

   const PROPERTY_STYLE = [
        "Single-Family" => [
            "A-Frame"                => "A-Frame",
            "Bungalow"               => "Bungalow",
            "Cape Cod"               => "Cape Cod",
            "Colonial"               => "Colonial",
            "Contemporary"           => "Contemporary",
            "Cottage"                => "Cottage",
            "Farmhouse"              => "Farmhouse",
            "Historic"               => "Historic",
            "Log Cabin"              => "Log Cabin",
            "Manufactured / Mobile"  => "Manufactured / Mobile",
            "Manufactured / Modular" => "Manufactured / Modular",
            "Modern"                 => "Modern",
            "Other"                  => "Other",
            "Raised Ranch"           => "Raised Ranch",
            "Ranch"                  => "Ranch",
            "Salt Box"               => "Salt Box",
            "Single Family Attached" => "Single Family Attached",
            "Split Level"            => "Split Level",
            "Tri-level"              => "Tri-level",
            "Tudor"                  => "Tudor",
            "Victorian"              => "Victorian",
        ],
        "Condo" => [
            'Co-Op'             => 'Co-Op',
            'High Rise'         => 'High Rise',
            'Loft'              => 'Loft',
            'One Level'         => 'One Level',
            'Town House'        => 'Town House',
            'Other'             => 'Other',
        ]
    ];

    const PROPERTY_TYPE = [
        "Multi-Family" => [
            "apartment"  => "Apartment" ,
            "other"  => "Other" ,
            "Side/Side" => "Side/Side",
            "Up/Down" => "Up/Down",
        ],
        "land_sale" => [
            "residential" => "Residential",
            "commercial"  => "Commercial",
        ],
        "Commercial_Rental" => [
            "all"          => "All",
            "health"       => "Health Care",
            "industrial"   => "Industrial",
            "office"       => "Office",
            "restaurant"   => "Restaurant",
            "retail"       => "Retail",
            "other"        => "Other",
        ],
        "Commercial_Sale" => [
            "all"          => "All",
            "industrial"   => "Industrial",
            "health"       => "Health Care",
            "hotel"        => "Hotel",
            "mixed use"    => "Mixed Use",
            "multi-family" => "Multi-Family",
            "office"       => "Office",
            "other"        => "Other",
        ],
        "Rental" => [
            "apartment"     => "Apartment",
            "condo"         => "Condo",
            "loft"          => "Loft",
            "single-family" => "Single-Family",
            "townhouse"     => "Townhouse",
        ],
    ];

    const SALE_TYPE = [
        "Rental"            => "Residental Property for Rent",
        "Condo"             => "Condo For Sale",
        "Single-Family"     => "Single-Family Home for Sale",
        "Multi-Family"      => "Multi-Family Home for Sale",
        "Commercial_Rental" => "Commercial Property for Lease",
        "Commercial_Sale"   => "Commercial Property for Sale",
        "land_sale"         => "Land for Sale"
    ];

    const WATER = [
        "Available" => "Available",
          // "Cistern"          => "Cistern",
          // "Common Meter"     => "Common Meter",
          // "Connected"        => "Connected",
        "Included in Fee"     => "Included in Fee",
        "Individual Meter"    => "Individual Meter",
        "Municipal Connected" => "Municipal Connected",
          // "None"             => "None",
          // "private"          => "Private",
          // "Public Available" => "Public Available",
          // "Public Connected" => "Public Connected",
        "Well"  => "Well",
        "Other" => "Other",
    ];

    const SEWER = [
        "Available"  => "Available",
        "Cesspool"  => "Cesspool",
        // "Common Meter" => "Common Meter",
        // "Connected"  => "Connected",
        "Included in Fee"     => "Included in Fee",
        "Municipal Connected" => "Municipal Connected",
        // "None"  => "None",
        "Septic System" => "Septic System",
        "Other"  => "Other",
        // "Pre-Treatment" => "Pre-Treatment",
        // "Public Avail" => "Public Avail",
        // "Storm"  => "Storm",
        // "Unknown"  => "Unknown",
    ];

    const PETS = [
        "pets_nopets"     => "No Pets",
        "pets_cats"       => "Cats",
        "pets_large"      => "Large (25 lbs+)",
        "pets_norestrict" => "No Restrictions",
        "pets_negotiable" => "Negotiable",
        "pets_small"      => "Small Dogs (under 25 lbs)",
    ];

    const UTILITIES = [
        "No Utilities Included"      => "No Utilities Included",
        "Heat Included"              => "Heat Included",
        "Electricity Included"       => "Electricity Included",
        "Heat and Electric Included" => "Heat and Electric Included",
        // "See Description"            => "See Description"
    ];

    const LAND_UTILITIES = [
        'electric_lu'  => 'Electric',
        'gas_lu'       => 'Gas',
        'muniwater_lu' => 'Muni Water',
        'none_lu'      => 'None',
        'sewer_lu'     => 'Sewer',
    ];

    const LAUNDRY = [
        "No Laundry"             => "No Laundry",
        "Laundry on Site"        => "Laundry on Site",
        "Laundry in Unit"        => "Laundry in Unit",
        "Washer / Dryer Hookups" => "Washer / Dryer Hookups",
    ];

    const PARKING = [
        "No Parking"         => "No Parking",
        "Off Street Parking" => "Off Street Parking",
        "Garage Parking"     => "Garage Parking"
    ];

    const AMENITIES = [
        'hfloors'         => 'Hardwood Floors',
        'carpet'          => 'Carpeted Floors',
        'tile'            => 'Tile Flooring',
        'stainless'       => 'Stainless Steel Appliances',
        'granite'         => 'Granite Countertops',
        'central'         => 'Central Air Conditioning',
        'furnishedapt'    => 'Furnished Apartment',
        'basementstorage' => 'Basement Storage',
        'fireplace'       => 'Fireplace',
        'yard'            => 'Yard',
        'ceiling'         => 'Ceiling Fan',
        'gourmet'         => 'Gourmet Kitchen',
    ];

    const CATS = [
        "Cats Allowed"     => "Cats Allowed",
        "Cats NOT Allowed" => "Cats NOT Allowed"
    ];

    const DOGS = [
        "Dogs Allowed"     => "Dogs Allowed",
        "Dogs NOT Allowed" => "Dogs NOT Allowed"
    ];

    const PROPERTYZONING = [
        'Condominium' => 'Condominium',
        'Multi-Family' => 'Multi-Family',
        'Residential' => 'Residential',
    ];

    const LAND_STATUS = [
        'approval' => 'Approval(s) Needed',
        'Finished Lot' => 'Finished Lot',
        'Other' => 'Other',
        'Raw Land' => 'Raw Land',
        'Rough Grade' => 'Rough Grade',
    ];
    
    const ROAD_OPTIONS = [
        'Black Tar' => 'Black Tar',
        'Blacktop' => 'Blacktop',
        'Concrete' => 'Concrete',
        'Dirt' => 'Dirt',
        'Gravel' => 'Gravel',
        'High Traffic' => 'High Traffic',
        'Municipal' => 'Municipal',
        'None' => 'None',
        'Oil' => 'Oil',
        'Paper' => 'Paper',
        'Private' => 'Private',
        'Sidewalks' => 'Sidewalks',
        'State' => 'State',
        'St Lites' => 'St Lites',
        'Tar & Chip' => 'Tar & Chip',
        'Unimproved' => 'Unimproved',
    ];

    const TOPOGRAPHY = [
        'Level' => 'Level',
        'Lowland' => 'Lowland',
        'Open' => 'Open',
        'Rocky' => 'Rocky',
        'Rolling' => 'Rolling',
        'Wetlands' => 'Wetlands',
        'Wooded' => 'Wooded',
    ];
    
    const LEASE_TYPE = [
        'Full Service' => 'Full Service',
        'Industrial Gross' => 'Industrial Gross',
        'NNN' => 'NNN',
        'Modified Gross' => 'Modified Gross',
        'Modified Net' => 'Modified Net',
        'Other' => 'Other',
    ];  

    const COMMERCIAL_SALE_SUB_TYPE = [
        "Office Condo"                             => "Office Condo",
        "Office Building"                          => "Office Building",
        "Office Medical office"                    => "Office Medical office",
        "Industrial Flex Space"                    => "Industrial Flex Space",
        "Industrial Manufacturing"                 => "Industrial Manufacturing",
        "Industrial Warehouse"                     => "Industrial Warehouse",
        "Industrial Storage Facility"              => "Industrial Storage Facility",
        "Industrial R&D"                           => "Industrial R&D",
        "Industrial Office Showroom"               => "Industrial Office Showroom",
        "Retail Condo"                             => "Retail Condo",
        "Retail Strip Center"                      => "Retail Strip Center",
        "Retail Restaurant"                        => "Retail Restaurant",
        "Retail Mall"                              => "Retail Mall",
        "Retail Free Standing Building"            => "Retail Free Standing Building",
        "Retail Service/ Gas Station"              => "Retail Service/ Gas Station",
        "Retail Special Use"                       => "Retail Special Use",
        "Retail Auto"                              => "Retail Auto",
        "Health Care Hospital"                     => "Health Care Hospital",
        "Health Care Assisted Living Center"       => "Health Care Assisted Living Center",
        "Health Care Nursing Home"                 => "Health Care Nursing Home",
        "Special Purpose Religious Facility"       => "Special Purpose Religious Facility",
        "Special Purpose Marina"                   => "Special Purpose Marina",
        "Special Purpose Golf Course"              => "Special Purpose Golf Course",
        "Special Purpose Theater"                  => "Special Purpose Theater",
        "Special Purpose Theme or activity center" => "Special Purpose Theme or activity center",
        "Special Purpose"                          => "Special Purpose",
        "Hotel Motel Bed and Breakfast"            => "Hotel Motel Bed and Breakfast",
        "Hotel/Motel Full Service"                 => "Hotel/Motel Full Service",
        "Hotel/Motel Limited Service"              => "Hotel/Motel Limited Service",
        "Multi Family Garden Low Rise"             => "Multi Family Garden Low Rise",
        "Multi Family Mid/ High Rise"              => "Multi Family Mid/ High Rise",
        "Multi Family Mobile Home"                 => "Multi Family Mobile Home"
    ];

    const AD_STATUS = [
        1 => 'Active',
        0 => 'Pending',
        2 => 'Sold',
        3 => 'Disabled',
        4 => 'Draft'
    ];
    const RECIPIENTS = ['riya.mansuri@growexx.com', 'tapan.panda@growexx.com'];

    const PROF_SUBCATEGORIES = [
        'alarms'      => 'Alarm Companies',
        'appliances'  => 'Appliances & Repair',
        'carpets'     => 'Carpet Install/Cleaning',
        'driveways'   => 'Driveway Paving/Sealing',
        'eletricians' => 'Electrical Contractors',
        'fences'      => 'Fencing Contractors',
        'garages'     => 'Garage Doors',
        'gutters'     => 'Gutter Install/Cleaning',
        'handymen'    => 'Handymen',
        'theaters'    => 'Home Theater',
        'hvac'        => 'HVAC Specialists',
        'landscapers' => 'Landscaping/Tree Service',
        'painters'    => 'Painting Companies',
        'pests'       => 'Pest Control',
        'pools'       => 'Pool Companies',
        'plumbers'    => 'Plumbing Companies',
        'roofers'     => 'Roofing Companies',
        'septic'      => 'Septic Services',
        'siding'      => 'Siding Companies',
        'tiles'       => 'Tile Contractors',
        'windows'     => 'Window Contractors',
    ];

    const WEB_URL = "1-800Realestate.com";
}
