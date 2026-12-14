<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ComputeController extends Controller
{
    public function index(){
        return view('compute.calculate');
    }
    public function compute(Request $request){
        LOG::debug('=== Debug Index ===');
        LOG::info('==== START INDEX ====');
       LOG::info('==== START COMPUTE ====');
       $firstNumber = $request->input('firstnumber');
      // dd($request);
       $secondNumber = $request->input('secondnumber');
       $sum=$this->sumOfNumbers($firstNumber, $secondNumber);
       LOG::info('SUM = '.$sum);
       $difference=$this->differenceOfNumbers($firstNumber, $secondNumber);
       LOG::info('DIFFERENCE = '.$difference);
       $product=$this->productOfNumbers($firstNumber, $secondNumber);
       LOG::info('PRODUCT = '.$product);
       //dd('error');
       $quotient=$this->quotientOfNumbers($firstNumber, $secondNumber);
       LOG::info('QUOTIENT = '.$quotient);
        LOG::info('==== END COMPUTE ====');

       return [
           'sum' => $sum,
           'difference' => $difference,
           'product' => $product,
           'quotient' => $quotient,
       ];
    }

    public function sumOfNumbers($firstNumber, $secondNumber){
        return $firstNumber + $secondNumber;

    }

    public function differenceOfNumbers($firstNumber, $secondNumber){
        return $firstNumber - $secondNumber;
    }

    public function productOfNumbers($firstNumber, $secondNumber){
        return $firstNumber * $secondNumber;
    }

    public function quotientOfNumbers($firstNumber, $secondNumber){
        if ((float) $secondNumber === 0.0) {
            return 'Cannot divide by zero';
        }

        return $firstNumber / $secondNumber;
    }
}