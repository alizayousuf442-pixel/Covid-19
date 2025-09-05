Route::middleware(['auth', 'hospital'])->prefix('hospital')->name('hospital.')->group(function () {
    Route::get('covidtests', [CovidTestController::class, 'index'])->name('covid.index');
    Route::get('covid-tests/{covidtest}/edit', [CovidTestController::class, 'edit'])->name('covid.edit');
    Route::put('covid-tests/{covidtest}', [CovidTestController::class, 'update'])->name('covid.update');
    Route::delete('covid-tests/{covidtest}', [CovidTestController::class, 'destroy'])->name('covid.destroy');

    Route::get('contacts', [ContactController::class, 'adminIndex'])->name('contacts.index');
    Route::delete('contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    Route::resource('vaccine', VaccineRegisterController::class, [
        'names' => [
            'index'   => 'vaccine.index',
            'create'  => 'vaccine.create',
            'store'   => 'vaccine.store',
            'edit'    => 'vaccine.edit',
            'update'  => 'vaccine.update',
            'destroy' => 'vaccine.destroy',
        ]
    ]);

    Route::get('statistics', function () {
        return view('hospital.statistics.index');
    })->name('statistics.index');

    Route::get('dashboard', [HospitalAuthController::class, 'index'])->name('dashboard');
});
