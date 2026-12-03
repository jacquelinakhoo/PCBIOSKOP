<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataQuery;
use Illuminate\Support\Facades\DB;

class CinemaController extends Controller
{
    // ================= AUTH =================

    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'EmailUser' => 'required',
            'Password' => 'required'
        ]);

        $conditions = array(
            'email' => $request->input('EmailUser'), 
            'password' => $request->input('Password')
        );

        $query = new DataQuery;
        $user = $query->getWhere('users', $conditions);

        if ($user) {
            session(['Username' => $user->name]); 
            session(['Role' => $user->Role]);
            session(['UserID' => $user->id]);

            if ($user->Role == 'admin') {
                return redirect()->intended('/dashboard/admin');
            } else if ($user->Role == 'staff') {
                return redirect()->intended('/dashboard/staff');
            } else {
                return redirect()->intended('/dashboard/customer');
            }
        } else {
            return redirect()->intended('/')->with('error', 'Invalid email or password!');
        }
    }

    public function register()
    {
        return view('register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'EmailUser' => 'required|unique:users,email',
            'Password' => 'required'
        ]);

        $dataUser = array(
            'name' => $request->input('name'),
            'email' => $request->input('EmailUser'),
            'password' => $request->input('Password'), 
            'Role' => 'customer' 
        );

        $query = new DataQuery;
        $query->insert('users', $dataUser);

        return redirect()->intended('/')->with('success', 'Account created successfully, please login!');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->intended('/');
    }

        // ================= DASHBOARDS =================

    public function dashboardAdmin() 
    { 
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movies'] = $query->getAllWhere('movies', ['MovieStatus' => 'Now Showing']);
        return view('dashboard', $data); // Point to the single view
    }

    public function dashboardStaff() 
    { 
        if (session('Role') != 'staff') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movies'] = $query->getAllWhere('movies', ['MovieStatus' => 'Now Showing']);
        return view('dashboard', $data); // Point to the single view
    }

    public function dashboardCustomer() 
    { 
        if (session('Role') != 'customer') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movies'] = $query->getAllWhere('movies', ['MovieStatus' => 'Now Showing']);
        return view('dashboard', $data); // Point to the single view
    }

    // ================= ADMIN MOVIES =================

    public function adminMovies()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movies'] = $query->getAll('movies'); 
        return view('adminmovies', $data);
    }

    public function addMovie()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        return view('addmovie'); 
    }

    public function processAddMovie(Request $request)
    {
        $request->validate([
            'Title' => 'required',
            'Duration' => 'required|integer',
            'Synopsis' => 'required',
            'MovieStatus' => 'required',
            'Poster' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $poster_name = "";
        $file = $request->file('Poster');

        if ($file) {
            $poster_name = time() . "_" . $file->getClientOriginalName(); 
            $upload_path = 'assets/img';
            $file->move($upload_path, $poster_name);
        }

        $movieData = array(
            'Title' => $request->input('Title'),
            'Duration' => $request->input('Duration'),
            'Synopsis' => $request->input('Synopsis'),
            'MovieStatus' => $request->input('MovieStatus'),
            'Poster' => $poster_name
        );

        $query = new DataQuery;
        $query->insert('movies', $movieData); 

        return redirect()->intended('/admin/movies')->with('success', 'Movie added successfully!');
    }

    public function editMovie($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movie'] = $query->getWhere('movies', ['MovieID' => $id]); 
        return view('editmovie', $data);
    }

    public function processEditMovie(Request $request, $id)
    {
        $request->validate([
            'Title' => 'required',
            'Duration' => 'required|integer',
            'Synopsis' => 'required',
            'MovieStatus' => 'required'
        ]);

        $query = new DataQuery;

        $movieData = array(
            'Title' => $request->input('Title'),
            'Duration' => $request->input('Duration'),
            'Synopsis' => $request->input('Synopsis'),
            'MovieStatus' => $request->input('MovieStatus')
        );

        $file = $request->file('Poster');
        if ($file) {
            $poster_name = time() . "_" . $file->getClientOriginalName(); 
            $upload_path = 'assets/img';
            $file->move($upload_path, $poster_name);
            $movieData['Poster'] = $poster_name;
        }

        $query->updateRecord('movies', ['MovieID' => $id], $movieData); 

        return redirect()->intended('/admin/movies')->with('success', 'Movie updated successfully!');
    }

    public function deleteMovie($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $query->deleteRecord('movies', 'MovieID', $id); // English function
        
        return redirect()->intended('/admin/movies')->with('success', 'Movie deleted successfully!');
    }


        // ================= ADMIN STUDIOS =================

    public function adminStudios()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['studios'] = $query->getAll('studios'); // Uses generic model function
        return view('adminstudios', $data);
    }

    public function addStudio()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        return view('addstudio');
    }

    public function processAddStudio(Request $request)
    {
        $request->validate([
            'StudioName' => 'required',
            'TotalSeats' => 'required|integer'
        ]);

        $studioData = array(
            'StudioName' => $request->input('StudioName'),
            'TotalSeats' => $request->input('TotalSeats')
        );

        $query = new DataQuery;
        $query->insert('studios', $studioData); 

        return redirect()->intended('/admin/studios')->with('success', 'Studio added successfully!');
    }

    public function editStudio($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['studio'] = $query->getWhere('studios', ['StudioID' => $id]); 
        return view('editstudio', $data);
    }

    public function processEditStudio(Request $request, $id)
    {
        $request->validate([
            'StudioName' => 'required',
            'TotalSeats' => 'required|integer'
        ]);

        $studioData = array(
            'StudioName' => $request->input('StudioName'),
            'TotalSeats' => $request->input('TotalSeats')
        );

        $query = new DataQuery;
        $query->updateRecord('studios', ['StudioID' => $id], $studioData); 

        return redirect()->intended('/admin/studios')->with('success', 'Studio updated successfully!');
    }

    public function deleteStudio($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $query->deleteRecord('studios', 'StudioID', $id); 
        
        return redirect()->intended('/admin/studios')->with('success', 'Studio deleted successfully!');
    }

        // ================= ADMIN SCHEDULES =================

    public function adminSchedules()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['schedules'] = $query->getSchedules(); // Uses the join query
        return view('adminschedules', $data);
    }

    public function addSchedule()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movies'] = $query->getAll('movies');
        $data['studios'] = $query->getAll('studios');
        return view('addschedule', $data);
    }

    public function processAddSchedule(Request $request)
    {
        $request->validate([
            'MovieID' => 'required',
            'StudioID' => 'required',
            'ShowDate' => 'required|date',
            'ShowTime' => 'required',
            'Price' => 'required|integer'
        ]);

        $scheduleData = array(
            'MovieID' => $request->input('MovieID'),
            'StudioID' => $request->input('StudioID'),
            'ShowDate' => $request->input('ShowDate'),
            'ShowTime' => $request->input('ShowTime'),
            'Price' => $request->input('Price')
        );

        $query = new DataQuery;
        
        // 1. Insert schedule and get the new ScheduleID
        $scheduleID = $query->insertGetID('schedules', $scheduleData);

        // 2. Get the studio's total seats
        $studio = $query->getWhere('studios', ['StudioID' => $request->input('StudioID')]);
        $totalSeats = $studio->TotalSeats;

        // 3. AUTO-GENERATE THE SEATS!
        for ($i = 1; $i <= $totalSeats; $i++) {
            $seatData = array(
                'ScheduleID' => $scheduleID,
                'SeatNumber' => $i, // Generates seats 1, 2, 3...
                'SeatStatus' => 'Available'
            );
            $query->insert('seats', $seatData);
        }

        return redirect()->intended('/admin/schedules')->with('success', 'Schedule added and seats generated successfully!');
    }

        // ================= ADMIN STAFF =================

    public function adminStaff()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        // Get only users where Role is 'staff'
        $data['staffs'] = $query->getAllWhere('users', ['Role' => 'staff']); 
        return view('adminstaff', $data);
    }

    public function addStaff()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        return view('addstaff');
    }

    public function processAddStaff(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'EmailUser' => 'required|unique:users,email',
            'Password' => 'required'
        ]);

        $dataUser = array(
            'name' => $request->input('name'),
            'email' => $request->input('EmailUser'),
            'password' => $request->input('Password'), 
            'Role' => 'staff' 
        );

        $query = new DataQuery;
        $query->insert('users', $dataUser);

        return redirect()->intended('/admin/staff')->with('success', 'Staff account created successfully!');
    }

    public function deleteStaff($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $query->deleteRecord('users', 'id', $id); // users table uses 'id', not 'UserID'
        
        return redirect()->intended('/admin/staff')->with('success', 'Staff account deleted successfully!');
    }

    public function editSchedule($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $data['schedule'] = $query->getWhere('schedules', ['ScheduleID' => $id]);
        $data['movies'] = $query->getAll('movies');
        $data['studios'] = $query->getAll('studios');
        return view('editschedule', $data);
    }

    public function processEditSchedule(Request $request, $id)
    {
        $request->validate([
            'MovieID' => 'required',
            'ShowDate' => 'required|date',
            'ShowTime' => 'required',
            'Price' => 'required|integer'
        ]);

        $scheduleData = array(
            'MovieID' => $request->input('MovieID'),
            'ShowDate' => $request->input('ShowDate'),
            'ShowTime' => $request->input('ShowTime'),
            'Price' => $request->input('Price')
        );

        $query = new DataQuery;
        $query->updateRecord('schedules', ['ScheduleID' => $id], $scheduleData); 

        return redirect()->intended('/admin/schedules')->with('success', 'Schedule updated successfully!');
    }

    public function deleteSchedule($id)
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        
        $query = new DataQuery;
        $query->deleteRecord('schedules', 'ScheduleID', $id); 
        
        return redirect()->intended('/admin/schedules')->with('success', 'Schedule deleted successfully!');
    }

        // ================= MOVIE BOOKING FLOW =================

        public function movieDetail(Request $request, $id)
    {
        if (!session('Username')) { return redirect('/'); }
        
        $query = new DataQuery;
        $data['movie'] = $query->getWhere('movies', ['MovieID' => $id]);
        
        $data['dates'] = $query->getMovieDate($id);
        
        $selectedDate = $request->input('date');
        
        // SAFETY NET: If they try to select a past date via URL, send them back
        if ($selectedDate && $selectedDate < date('Y-m-d')) {
            return redirect()->intended('/movie/detail/' . $id)->with('error', 'That date has already passed.');
        }

        if (!$selectedDate && count($data['dates']) > 0) {
            $selectedDate = $data['dates'][0]->ShowDate;
        }
        
        $data['selectedDate'] = $selectedDate;
        
        if ($selectedDate) {
            $data['schedules'] = $query->getSchedulesByDate($id, $selectedDate);
        } else {
            $data['schedules'] = []; 
        }
        
        return view('moviedetail', $data); 
    }
    
    public function selectSeats($scheduleId)
    {
        if (!session('Username')) { return redirect('/'); }
        
        $query = new DataQuery;
        $data['schedule'] = $query->getWhere('schedules', ['ScheduleID' => $scheduleId]);
        
        // We need the movie title too
        $data['movie'] = $query->getWhere('movies', ['MovieID' => $data['schedule']->MovieID]);
        
        // Get all seats for this schedule
        $data['seats'] = $query->getAllWhere('seats', ['ScheduleID' => $scheduleId]);
        
        return view('selectseats', $data);
    }

    public function processBooking(Request $request)
    {
        if (!session('Username')) { return redirect('/'); }

        $request->validate([
            'ScheduleID' => 'required',
            'selected_seats' => 'required' // This will be an array of SeatsID
        ]);

        $scheduleId = $request->input('ScheduleID');
        $selectedSeats = $request->input('selected_seats'); // Array of seat IDs
        $userId = session('UserID');

        $query = new DataQuery;

        // 1. Get schedule to calculate total price
        $schedule = $query->getWhere('schedules', ['ScheduleID' => $scheduleId]);
        $totalPrice = count($selectedSeats) * $schedule->Price;

        // 2. Generate a random Ticket Code for the QR (e.g., TKT-A1B2C3)
        $ticketCode = 'TKT-' . strtoupper(substr(md5(uniqid()), 0, 6));

        // 3. Insert the Order
        $orderData = array(
            'UserID' => $userId,
            'ScheduleID' => $scheduleId,
            'TotalPrice' => $totalPrice,
            'OrderStatus' => 'Pending',
            'OrderDate' => date('Y-m-d'),
            'PaymentMethod' => 'QRIS',
            'TicketCode' => $ticketCode
        );
        
        $orderId = $query->insertGetID('orders', $orderData);

        // 4. Loop through the selected seats
        foreach ($selectedSeats as $seatId) {
            // Insert into OrderDetails
            $detailData = array(
                'OrderID' => $orderId,
                'SeatsID' => $seatId,
                'TicketPrice' => $schedule->Price
            );
            $query->insert('orderdetails', $detailData);

            // Update Seat Status to Booked
            $query->updateRecord('seats', ['SeatsID' => $seatId], ['SeatStatus' => 'Booked']);
        }

        return redirect()->intended('/movie/ticket/' . $orderId)->with('success', 'Ticket booked successfully!');
    }

        public function viewTicket($orderId)
    {
        if (!session('Username')) { return redirect('/'); }
        
        $query = new DataQuery;
        $data['order'] = $query->getWhere('orders', ['OrderID' => $orderId]);
        $data['schedule'] = $query->getWhere('schedules', ['ScheduleID' => $data['order']->ScheduleID]);
        $data['movie'] = $query->getWhere('movies', ['MovieID' => $data['schedule']->MovieID]);
        
        // ADD THIS LINE: Fetch the studio
        $data['studio'] = $query->getWhere('studios', ['StudioID' => $data['schedule']->StudioID]);
        
        $data['details'] = DB::table('orderdetails')
                             ->join('seats', 'orderdetails.SeatsID', '=', 'seats.SeatsID')
                             ->where('orderdetails.OrderID', $orderId)
                             ->select('seats.SeatNumber', 'orderdetails.TicketPrice')
                             ->get();

        return view('viewticket', $data);
    }

    public function myTickets()
    {
        if (!session('Username')) { return redirect('/'); }
        
        $query = new DataQuery;
        $data['orders'] = $query->getUserOrders(session('UserID'));
        
        return view('mytickets', $data); // <--- Must match the file name exactly
    }

    public function adminSettings()
    {
        if (session('Role') != 'admin') { return redirect('/'); }
        $query = new DataQuery;
        $data['settings'] = $query->getWhere('settings', ['SettingID' =>1]);
        return view('settings', $data);
    }

    public function processEditSettings(Request $request)
    {
        if (session('Role') != 'admin') { return redirect('/'); }

        $request->validate([
            'BusinessName' => 'required',
            'Owner' => 'required',
            'Address' => 'required',
            'Logo' => 'image|mimes:jpeg,png,jpg|max:2048',
            'Icon' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $query = new DataQuery;

        $settingsData = array(
            'BusinessName' => $request->input('BusinessName'),
            'Owner' => $request->input('Owner'),
            'Address' => $request->input('Address')
        );

        $fileLogo = $request->file('Logo');
        if ($fileLogo) {
            $logo_name = time() . "_" . $fileLogo->getClientOriginalName();
            $upload_path = 'assets/img';
            $fileLogo->move($upload_path, $logo_name);
            $settingsData['Logo'] = $logo_name;
        }

        $fileIcon = $request->file('Icon');
        if ($fileIcon) {
            $icon_name = time() . "_" . $fileIcon->getClientOriginalName();
            $upload_path = 'assets/img';
            $fileIcon->move($upload_path, $icon_name);
            $settingsData['Icon'] = $icon_name;
        }

        $query->updateRecord('settings', ['SettingID' => 1], $settingsData);

        return redirect()->intended('/admin/settings')->with('success', 'Settings updated successfully!');
    }

        // ================= STAFF SCANNER =================

    public function scanPage()
    {
        // Allow both staff and admin to access this page
        if (session('Role') != 'staff' && session('Role') != 'admin') { return redirect('/'); }
        return view('scan');
    }

    public function processScan(Request $request)
    {
        if (session('Role') != 'staff' && session('Role') != 'admin') { return redirect('/'); }
        
        $request->validate([
            'TicketCode' => 'required'
        ]);

        $ticketCode = $request->input('TicketCode');
        $query = new DataQuery;

        // 1. Find the order by Ticket Code
        $order = $query->getWhere('orders', ['TicketCode' => $ticketCode]);

        if (!$order) {
            return redirect()->intended('/staff/scan')->with('error', 'Ticket code not found!');
        }

        // 2. Check if it's already paid
        if ($order->OrderStatus == 'Paid') {
            return redirect()->intended('/staff/scan')->with('error', 'This ticket has already been scanned and paid!');
        }

        // 3. Update the status to Paid
        $query->updateRecord('orders', ['OrderID' => $order->OrderID], ['OrderStatus' => 'Paid']);

        return redirect()->intended('/staff/scan')->with('success', 'Ticket ' . $ticketCode . ' successfully validated and marked as Paid!');
    }
}