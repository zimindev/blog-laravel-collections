<?php

Order::all()->where('status', 'new')->count();   // loads the whole table
Order::where('status', 'new')->count();          // the database will count it
