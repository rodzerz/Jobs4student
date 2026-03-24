<?php
 
namespace App\Http\Controllers;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use Hash;
use Illuminate\Http\RedirectResponse;
   
class AuthController extends Controller
{
    /**
     * Parāda login formu
     */
    public function index()
    {
        return view('auth.login');
    }  
       
    /**
     * Parāda reģistrācijas formu
     */
    public function registration()
    {
        return view('auth.register');
    }
       
    /**
     * Apstrādā login pieprasījumu
     */
    public function doLogin(Request $request): RedirectResponse
    {
        // Validē ievadītos datus
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    
        // Paņem tikai email un password
        $credentials = $request->only('email', 'password');

        // Mēģina ielogoties
        if (Auth::attempt($credentials)) {
            return redirect()->intended('dashboard')
                        ->withSuccess('Tu veiksmīgi ielogojies!');
        }
   
        // Ja nepareizi dati
        return redirect("login")->withError('Nepareizs epasts vai parole');
    }
       
    /**
     * Apstrādā reģistrāciju
     */
    public function doRegistration(Request $request): RedirectResponse
    {  
        // Validācija
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',            // vismaz 8 simboli
                'max:255',
                'confirmed',        // jābūt password_confirmation
                'regex:/[a-z]/',    // mazais burts
                'regex:/[A-Z]/',    // lielais burts
                'regex:/[0-9]/',    // cipars
            ],
            'role'     => 'required|string|in:user,admin', // tikai šīs vērtības
            'numurs'   => 'required|string|min:8|max:20',  // telefona numurs
        ]);
            
        // Paņem visus datus
        $data = $request->all();

        // Izveido lietotāju
        $user = $this->create($data);
             
        // Automātiski ielogojas pēc reģistrācijas
        Auth::login($user); 
 
        return redirect("dashboard")->withSuccess('Reģistrācija veiksmīga!');
    }
     
    /**
     * Dashboard lapa
     */
    public function dashboard()
    {
        // Ja lietotājs ir ielogojies
        if(Auth::check()){
            return view('dashboard');
        }
   
        // Ja nav → uz login
        return redirect("login")->withError('Nav piekļuves');
    }
     
    /**
     * Izveido jaunu lietotāju datubāzē
     */
    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), // parole tiek hashota
            'role' => $data['role'],
            'numurs' => $data['numurs']
        ]);
    }
     
    /**
     * Logout funkcija
     */
    public function logout(): RedirectResponse
    {
        Session::flush();   // iztīra session
        Auth::logout();     // izlogojas
   
        return redirect('/'); // uz sākumlapu
    }
}