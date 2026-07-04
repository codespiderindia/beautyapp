<?php 

use App\Models\Category;
use Illuminate\Support\Facades\Mail;
use App\User;
use Illuminate\Support\Facades\DB;


function getProfileImage($celebId)
{
    $user = User::where(['id' => $celebId])->first();
    if(!empty($user)){
        if($user->type == 'normal'){
            if($user['profile']){
             $url = url('public/images/profile/' . $user['profile']);
            }
            else{
             $url = url('public/images/user_default.png');
            }
        }else{
            $url = $user['profile'];
        }
    }
    return $url;
}
function getImage($folder,$name){
    if($name){
        $url = url('public/images/'.$folder.'/' . $name);
       }
       else{
        $url = url('public/images/user_default.png');
       }
       return $url;
}

function dateDiff($FromDateTime, $ToDateTime)
{
    $start = date_create($FromDateTime);
    $end = date_create($ToDateTime); // Current time and date
    return $diff = date_diff($start, $end);
    echo 'The difference is ';
    echo $diff->y . ' years, ';
    echo $diff->m . ' months, ';
    echo $diff->d . ' days, ';
    echo $diff->h . ' hours, ';
    echo $diff->i . ' minutes, ';
    echo $diff->s . ' seconds';
    // Output: The difference is 28 years, 5 months, 19 days, 20 hours, 34 minutes, 36 seconds
    echo 'The difference in days : ' . $diff->days;
    // Output: The difference in days : 10398

}


function get_category_name($cid){
    $cat = DB::table('services')->where('id',$cid)->first();
    if($cat){
        return $cat->service_name;
    }
    
}

function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}



    
    
/* -----Wallet Functions----- */


/*
Description: To add data into user wallet
*/
function addToWallet($Input = array(), $UserID, $StatusID = 5)
{
//$this->db->trans_start();
/*$OpeningWalletAmount = $this->getUserWalletOpeningBalance($UserID, 'ClosingWalletAmount');
$OpeningCashBonus = $this->getUserWalletOpeningBalance($UserID, 'ClosingCashBonus');*/
$OpeningWalletAmount = getUserWalletOpeningBalance($UserID, 'ClosingWalletAmount');
$OpeningCashBonus = getUserWalletOpeningBalance($UserID, 'ClosingCashBonus');
$InsertData = array_filter(array(
    "UserID" => $UserID,
    "Amount" => @$Input['Amount'],
    "OpeningWalletAmount" => $OpeningWalletAmount,
   // "OpeningWinningAmount" => $OpeningWinningAmount,
    "OpeningCashBonus" => $OpeningCashBonus,
    "WalletAmount" => @$Input['WalletAmount'],
  //  "WinningAmount" => @$Input['WinningAmount'],
    "CashBonus" => @$Input['CashBonus'],
    "ClosingWalletAmount" => ($StatusID == 5) ? (($OpeningWalletAmount != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningWalletAmount + @$Input['WalletAmount'] : $OpeningWalletAmount - @$Input['WalletAmount']) : @$Input['WalletAmount']) : $OpeningWalletAmount,
   // "ClosingWinningAmount" => ($StatusID == 5) ? (($OpeningWinningAmount != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningWinningAmount + @$Input['WinningAmount'] : $OpeningWinningAmount - @$Input['WinningAmount']) : @$Input['WinningAmount']) : $OpeningWinningAmount,
    "ClosingCashBonus" => ($StatusID == 5) ? (($OpeningCashBonus != 0) ? ((@$Input['TransactionType'] == 'Cr') ? $OpeningCashBonus + @$Input['CashBonus'] : $OpeningCashBonus - @$Input['CashBonus']) : @$Input['CashBonus']) : $OpeningCashBonus,
    "Currency" => @$Input['Currency'],
    "CouponCode" => @$Input['CouponCode'],
    "PaymentGateway" => @$Input['PaymentGateway'],
    "TransactionType" => @$Input['TransactionType'],
    "TransactionID" => (!empty($Input['TransactionID'])) ? $Input['TransactionID'] : substr(hash('sha256', mt_rand() . microtime()), 0, 20),
    "Narration" => @$Input['Narration'],
   // "EntityID" => @$Input['EntityID'],
   // "UserTeamID" => @$Input['UserTeamID'],
    "CouponDetails" => @$Input['CouponDetails'],
    "PaymentGatewayResponse" => @$Input['PaymentGatewayResponse'],
    "EntryDate" => date("Y-m-d H:i:s"),
    "StatusID" => $StatusID
));

$WalletID = DB::table('users_wallet')->insertGetId($InsertData);
//$this->db->insert('users_wallet', $InsertData);
//$WalletID = $this->db->insert_id();

/* Update User Balance */
$user = User::where('id',$UserID)->first();



if ($StatusID == 5) {
    switch (@$Input['Narration']) {
        case 'Deposit Money':
        case 'Admin Deposit Money':
            //$this->db->set('WalletAmount', 'WalletAmount+' . @$Input['Amount'], FALSE);
        $user->WalletAmount = $user->WalletAmount + @$Input['Amount'];
            break;
        case 'Lead Purchase':
            $user->WalletAmount = $user->WalletAmount - @$Input['Amount'];
            /*$this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
            if (@$Input['WithdrawalStatus'] == 1) {
                $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount+' . @$Input['WinningAmount'], FALSE);
            }*/
            break;
       /* case 'Join Contest Winning':
            $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
            break;
        case 'Join Contest':
            $this->db->set('WalletAmount', 'WalletAmount-' . @$Input['WalletAmount'], FALSE);
            $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
            $this->db->set('CashBonus', 'CashBonus-' . @$Input['CashBonus'], FALSE);
            break;
        case 'Cancel Contest':
            $this->db->set('WalletAmount', 'WalletAmount+' . @$Input['WalletAmount'], FALSE);
            $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
            $this->db->set('CashBonus', 'CashBonus+' . @$Input['CashBonus'], FALSE);
            break;
        case 'Wrong Winning Distribution':
            $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
            break;

        case 'Signup Bonus':
        case 'Verification Bonus':
        case 'First Deposit Bonus':
        case 'Referral Bonus':
        case 'Admin Cash Bonus':
        case 'Coupon Discount':
            $this->db->set('CashBonus', 'CashBonus+' . @$Input['Amount'], FALSE);
            break;
        case 'Withdrawal Request':
            $this->db->set('WinningAmount', 'WinningAmount-' . @$Input['WinningAmount'], FALSE);
            if (@$Input['WithdrawalStatus'] == 1) {
                $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount+' . @$Input['WinningAmount'], FALSE);
            }
            break;
        case 'Withdrawal Reject':
            $this->db->set('WinningAmount', 'WinningAmount+' . @$Input['WinningAmount'], FALSE);
            $this->db->set('WithdrawalHoldAmount', 'WithdrawalHoldAmount-' . @$Input['WinningAmount'], FALSE);
            break;*/
        default:
            break;
    }
    /*$this->db->where('UserID', $UserID);
    $this->db->limit(1);
    $this->db->update('tbl_users');*/
    $user->save();
}

/*$this->db->trans_complete();
if ($this->db->trans_status() === FALSE) {
    return FALSE;
}*/
return $WalletID;
}

/*
Description: To get user wallet opening balance
*/

function getUserWalletOpeningBalance($UserID, $Field)
{

$Query = DB::table('users_wallet')
        ->select(DB::raw('IF(' . $Field . ' IS NULL,0,' . $Field . ') Amount'))
        ->where('UserID',$UserID)
        ->orderBy('WalletID','desc')
        ->limit(1)
        ->first();

if ($Query) {
     return $Query->Amount;
} else {
   
    $Query = DB::table('users_wallet')
        ->select(DB::raw(str_replace("Closing", "", $Field) . ' Amount'))
        ->where('UserID',$UserID)
        ->orderBy('WalletID','desc')
        ->limit(1)
        ->first();
   return $Query->Amount; 
}


}

function testWallet(){
$res=$this->getUserWalletOpeningBalance('941','ClosingWalletAmount');
var_dump($res);

/* Add Wallet Pre Request */

}


   // function creditWallet($Input = array(), $UserID, $CouponID = NULL){
/*function creditWallet(){
$TransactionID = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
$InsertData = array(
    "Amount" => 100,
    "WalletAmount" => 100,
    "TransactionType" => 'Cr',
    "TransactionID" => $TransactionID,
    "Narration" => 'Deposit Money',
    "EntryDate" => date("Y-m-d H:i:s")
);
echo  $WalletID = addToWallet($InsertData, 36);
}

function debitWallet(){
    $WalletData = array(
        "Amount" => 25,
        "WalletAmount" => 25,
        "TransactionType" => 'Dr',
        "Narration" => 'Lead Purchase',
        "EntryDate" => date("Y-m-d H:i:s"),
        //"WithdrawalStatus" => 1
    );
    $this->addToWallet($WalletData, 36);
}
*/

/* --------------------------- */