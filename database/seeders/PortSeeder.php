<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::table('ports')->truncate();
    DB::table('ports')->insert([
      [
        'id' => '1',
        'PID' => '301',
        'region_id' => '1',
        'country_id' => '101',
        'name' => 'Fomboni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2',
        'PID' => '302',
        'region_id' => '1',
        'country_id' => '101',
        'name' => 'Moroni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '3',
        'PID' => '303',
        'region_id' => '1',
        'country_id' => '101',
        'name' => 'Mutsamudu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '4',
        'PID' => '307',
        'region_id' => '1',
        'country_id' => '104',
        'name' => 'Lamu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '5',
        'PID' => '308',
        'region_id' => '1',
        'country_id' => '104',
        'name' => 'Malindi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '6',
        'PID' => '309',
        'region_id' => '1',
        'country_id' => '104',
        'name' => 'Mombasa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '7',
        'PID' => '310',
        'region_id' => '1',
        'country_id' => '105',
        'name' => 'Port Victoria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '8',
        'PID' => '311',
        'region_id' => '1',
        'country_id' => '106',
        'name' => 'Berbera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '9',
        'PID' => '312',
        'region_id' => '1',
        'country_id' => '106',
        'name' => 'Kismayu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '10',
        'PID' => '316',
        'region_id' => '1',
        'country_id' => '107',
        'name' => 'Sudan Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '11',
        'PID' => '319',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Chake Chake',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '12',
        'PID' => '320',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Dar es Salaam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '13',
        'PID' => '321',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Kilwa Kivinje',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '14',
        'PID' => '325',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Mtwara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '15',
        'PID' => '327',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Pangani',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '16',
        'PID' => '328',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Tanga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '17',
        'PID' => '330',
        'region_id' => '1',
        'country_id' => '108',
        'name' => 'Zanzibar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '18',
        'PID' => '331',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Algiers',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '19',
        'PID' => '332',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Arzew',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '20',
        'PID' => '333',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Arzew El-Djedid',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '21',
        'PID' => '334',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Annaba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '22',
        'PID' => '335',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Bejaia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '23',
        'PID' => '336',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Beni Saf',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '24',
        'PID' => '338',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Collo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '25',
        'PID' => '339',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Dellys',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '26',
        'PID' => '341',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Ghazaouet',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '27',
        'PID' => '342',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Jijel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '28',
        'PID' => '343',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Mers El Kebir',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '29',
        'PID' => '344',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Mostaganem',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '30',
        'PID' => '345',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Oran',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '31',
        'PID' => '346',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Methanier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '32',
        'PID' => '347',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Skikda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '33',
        'PID' => '348',
        'region_id' => '2',
        'country_id' => '109',
        'name' => 'Tenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '34',
        'PID' => '353',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Ain Sukhna Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '35',
        'PID' => '354',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Alexandria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '36',
        'PID' => '356',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Berenice',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '37',
        'PID' => '357',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Damietta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '38',
        'PID' => '358',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'East Port Said',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '39',
        'PID' => '359',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'El-Dekheila',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '40',
        'PID' => '360',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'El-Sokhna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '41',
        'PID' => '363',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Mersa Matruh',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '42',
        'PID' => '365',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Said',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '43',
        'PID' => '366',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Ras Budran',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '44',
        'PID' => '367',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Ras Shukheir',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '45',
        'PID' => '368',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Ras Sudr Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '46',
        'PID' => '369',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Ras Gharib',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '47',
        'PID' => '371',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Sidi Kerir Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '48',
        'PID' => '373',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Sharm El-Sheikh',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '49',
        'PID' => '376',
        'region_id' => '2',
        'country_id' => '110',
        'name' => 'Zeit Bay Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '50',
        'PID' => '377',
        'region_id' => '2',
        'country_id' => '111',
        'name' => 'Abu Kammash',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '51',
        'PID' => '380',
        'region_id' => '2',
        'country_id' => '111',
        'name' => 'Benghazi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '52',
        'PID' => '386',
        'region_id' => '2',
        'country_id' => '111',
        'name' => 'Ras Lanuf',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '53',
        'PID' => '387',
        'region_id' => '2',
        'country_id' => '111',
        'name' => 'Sirte',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '54',
        'PID' => '389',
        'region_id' => '2',
        'country_id' => '111',
        'name' => 'Tripoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '55',
        'PID' => '392',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Agadir',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '56',
        'PID' => '394',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Casablanca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '57',
        'PID' => '396',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'El-Jadida',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '58',
        'PID' => '397',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Essaouira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '59',
        'PID' => '398',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Jorf Lasfar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '60',
        'PID' => '400',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Laayoune',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '61',
        'PID' => '401',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Mohammedia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '62',
        'PID' => '403',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Safi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '63',
        'PID' => '406',
        'region_id' => '2',
        'country_id' => '112',
        'name' => 'Tanger (Tangier)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '64',
        'PID' => '408',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'Gabes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '65',
        'PID' => '409',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'La Goulette',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '66',
        'PID' => '410',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'Menzel Bourguiba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '67',
        'PID' => '411',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'Rades',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '68',
        'PID' => '413',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'Sousse',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '69',
        'PID' => '414',
        'region_id' => '2',
        'country_id' => '113',
        'name' => 'Zarzis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '70',
        'PID' => '416',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Cabinda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '71',
        'PID' => '418',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Takula Terminal (Fouta)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '72',
        'PID' => '419',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Futila Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '73',
        'PID' => '420',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Lobito',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '74',
        'PID' => '422',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Malongo Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '75',
        'PID' => '424',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Lombo Marine Terminal (Manga Grande)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '76',
        'PID' => '425',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Namibe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '77',
        'PID' => '426',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Kiabo Marine Terminal (Nzeto)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '78',
        'PID' => '427',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Klame Marine Terminal (Nzeto)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '79',
        'PID' => '428',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Porto Amboim',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '80',
        'PID' => '429',
        'region_id' => '3',
        'country_id' => '114',
        'name' => 'Palanca Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '81',
        'PID' => '431',
        'region_id' => '3',
        'country_id' => '115',
        'name' => 'Banana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '82',
        'PID' => '432',
        'region_id' => '3',
        'country_id' => '115',
        'name' => 'Boma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '83',
        'PID' => '433',
        'region_id' => '3',
        'country_id' => '115',
        'name' => 'Matadi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '84',
        'PID' => '434',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Andoany',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '85',
        'PID' => '438',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Mananjary',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '86',
        'PID' => '439',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Morondava',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '87',
        'PID' => '440',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Saint Louis Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '88',
        'PID' => '441',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Toamasina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '89',
        'PID' => '442',
        'region_id' => '3',
        'country_id' => '116',
        'name' => 'Tolagnaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '90',
        'PID' => '444',
        'region_id' => '3',
        'country_id' => '117',
        'name' => 'Port Louis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '91',
        'PID' => '445',
        'region_id' => '3',
        'country_id' => '118',
        'name' => 'Beira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '92',
        'PID' => '446',
        'region_id' => '3',
        'country_id' => '118',
        'name' => 'Maputo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '93',
        'PID' => '447',
        'region_id' => '3',
        'country_id' => '118',
        'name' => 'Nacala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '94',
        'PID' => '448',
        'region_id' => '3',
        'country_id' => '118',
        'name' => 'Pemba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '95',
        'PID' => '449',
        'region_id' => '3',
        'country_id' => '118',
        'name' => 'Quelimane',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '96',
        'PID' => '451',
        'region_id' => '3',
        'country_id' => '119',
        'name' => 'Walvis Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '97',
        'PID' => '452',
        'region_id' => '3',
        'country_id' => '120',
        'name' => 'East Port Reunion (New)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '98',
        'PID' => '454',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Cape Town',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '99',
        'PID' => '455',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Durban',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '100',
        'PID' => '456',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'East London',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '101',
        'PID' => '457',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Mossel Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '102',
        'PID' => '459',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Port Elizabeth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '103',
        'PID' => '461',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Richards Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '104',
        'PID' => '462',
        'region_id' => '3',
        'country_id' => '121',
        'name' => 'Saldanha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '105',
        'PID' => '465',
        'region_id' => '4',
        'country_id' => '123',
        'name' => 'Cotonou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '106',
        'PID' => '466',
        'region_id' => '4',
        'country_id' => '124',
        'name' => 'Douala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '107',
        'PID' => '467',
        'region_id' => '4',
        'country_id' => '125',
        'name' => 'Ingles',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '108',
        'PID' => '468',
        'region_id' => '4',
        'country_id' => '125',
        'name' => 'Porto Da Palmeira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '109',
        'PID' => '469',
        'region_id' => '4',
        'country_id' => '125',
        'name' => 'Porto Novo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '110',
        'PID' => '470',
        'region_id' => '4',
        'country_id' => '125',
        'name' => 'Porto Da Praia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '111',
        'PID' => '471',
        'region_id' => '4',
        'country_id' => '125',
        'name' => 'Porto Grande',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '112',
        'PID' => '474',
        'region_id' => '4',
        'country_id' => '126',
        'name' => 'Bangui',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '113',
        'PID' => '475',
        'region_id' => '4',
        'country_id' => '127',
        'name' => 'Djeno Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '114',
        'PID' => '477',
        'region_id' => '4',
        'country_id' => '127',
        'name' => 'Pointe Noire',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '115',
        'PID' => '478',
        'region_id' => '4',
        'country_id' => '127',
        'name' => 'N\'Kossa Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '116',
        'PID' => '479',
        'region_id' => '4',
        'country_id' => '128',
        'name' => 'Espoir Terminal (Abidjan)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '117',
        'PID' => '481',
        'region_id' => '4',
        'country_id' => '128',
        'name' => 'Abidjan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '118',
        'PID' => '482',
        'region_id' => '4',
        'country_id' => '128',
        'name' => 'San Pedro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '119',
        'PID' => '483',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Bata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '120',
        'PID' => '485',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Ceiba Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '121',
        'PID' => '486',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Cogo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '122',
        'PID' => '487',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Luba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '123',
        'PID' => '488',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Malabo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '124',
        'PID' => '489',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Puerto Iradier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '125',
        'PID' => '490',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Punta Europa Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '126',
        'PID' => '491',
        'region_id' => '4',
        'country_id' => '129',
        'name' => 'Zafiro Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '127',
        'PID' => '492',
        'region_id' => '4',
        'country_id' => '130',
        'name' => 'Libreville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '128',
        'PID' => '493',
        'region_id' => '4',
        'country_id' => '130',
        'name' => 'Lucina Terminal (Mayumba)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '129',
        'PID' => '494',
        'region_id' => '4',
        'country_id' => '130',
        'name' => 'M-Bya Terminal (Mayumba)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '130',
        'PID' => '497',
        'region_id' => '4',
        'country_id' => '130',
        'name' => 'Port Gentil',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '131',
        'PID' => '498',
        'region_id' => '4',
        'country_id' => '131',
        'name' => 'Banjul',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '132',
        'PID' => '500',
        'region_id' => '4',
        'country_id' => '132',
        'name' => 'Saltpond',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '133',
        'PID' => '501',
        'region_id' => '4',
        'country_id' => '132',
        'name' => 'Takoradi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '134',
        'PID' => '502',
        'region_id' => '4',
        'country_id' => '132',
        'name' => 'Tema',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '135',
        'PID' => '503',
        'region_id' => '4',
        'country_id' => '133',
        'name' => 'Conakry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '136',
        'PID' => '505',
        'region_id' => '4',
        'country_id' => '134',
        'name' => 'Bissau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '137',
        'PID' => '506',
        'region_id' => '4',
        'country_id' => '134',
        'name' => 'Bolama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '138',
        'PID' => '507',
        'region_id' => '4',
        'country_id' => '135',
        'name' => 'Buchanan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '139',
        'PID' => '508',
        'region_id' => '4',
        'country_id' => '135',
        'name' => 'Greenville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '140',
        'PID' => '509',
        'region_id' => '4',
        'country_id' => '135',
        'name' => 'Cape Palmas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '141',
        'PID' => '510',
        'region_id' => '4',
        'country_id' => '135',
        'name' => 'Monrovia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '142',
        'PID' => '511',
        'region_id' => '4',
        'country_id' => '136',
        'name' => 'Nouadhibou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '143',
        'PID' => '512',
        'region_id' => '4',
        'country_id' => '136',
        'name' => 'Nouakchott',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '144',
        'PID' => '516',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Calabar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '145',
        'PID' => '517',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Escravos Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '146',
        'PID' => '518',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Koko',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '147',
        'PID' => '520',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Onitsha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '148',
        'PID' => '521',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Onne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '149',
        'PID' => '523',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Port Harcourt',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '150',
        'PID' => '524',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Sapele',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '151',
        'PID' => '525',
        'region_id' => '4',
        'country_id' => '138',
        'name' => 'Warri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '152',
        'PID' => '526',
        'region_id' => '4',
        'country_id' => '139',
        'name' => 'Santo Antonio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '153',
        'PID' => '527',
        'region_id' => '4',
        'country_id' => '139',
        'name' => 'Sao Tome',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '154',
        'PID' => '528',
        'region_id' => '4',
        'country_id' => '140',
        'name' => 'Dakar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '155',
        'PID' => '530',
        'region_id' => '4',
        'country_id' => '140',
        'name' => 'Lyndiane',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '156',
        'PID' => '532',
        'region_id' => '4',
        'country_id' => '141',
        'name' => 'Freetown',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '157',
        'PID' => '533',
        'region_id' => '4',
        'country_id' => '141',
        'name' => 'Pepel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '158',
        'PID' => '535',
        'region_id' => '4',
        'country_id' => '142',
        'name' => 'Kpeme',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '159',
        'PID' => '536',
        'region_id' => '4',
        'country_id' => '142',
        'name' => 'Lome',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '160',
        'PID' => '538',
        'region_id' => '5',
        'country_id' => '144',
        'name' => 'Puerto De Caldera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '161',
        'PID' => '540',
        'region_id' => '5',
        'country_id' => '144',
        'name' => 'Puerto Limon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '162',
        'PID' => '541',
        'region_id' => '5',
        'country_id' => '144',
        'name' => 'Puerto Moin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '163',
        'PID' => '542',
        'region_id' => '5',
        'country_id' => '144',
        'name' => 'Puerto Puntarenas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '164',
        'PID' => '543',
        'region_id' => '5',
        'country_id' => '144',
        'name' => 'Puerto Quepos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '165',
        'PID' => '544',
        'region_id' => '5',
        'country_id' => '145',
        'name' => 'Acajutla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '166',
        'PID' => '545',
        'region_id' => '5',
        'country_id' => '145',
        'name' => 'La Libertad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '167',
        'PID' => '546',
        'region_id' => '5',
        'country_id' => '145',
        'name' => 'La Union',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '168',
        'PID' => '548',
        'region_id' => '5',
        'country_id' => '146',
        'name' => 'Puerto Barrios',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '169',
        'PID' => '549',
        'region_id' => '5',
        'country_id' => '146',
        'name' => 'Puerto Quetzal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '170',
        'PID' => '551',
        'region_id' => '5',
        'country_id' => '146',
        'name' => 'Santo Tomas De Castilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '171',
        'PID' => '552',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'Coxen Hole',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '172',
        'PID' => '553',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'La Ceiba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '173',
        'PID' => '554',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'Puerto Castilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '174',
        'PID' => '555',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'Puerto Cortes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '175',
        'PID' => '556',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'San Lorenzo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '176',
        'PID' => '557',
        'region_id' => '5',
        'country_id' => '147',
        'name' => 'Tela',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '177',
        'PID' => '558',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Altamira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '178',
        'PID' => '560',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Mazatian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '179',
        'PID' => '561',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Dos Bocas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '180',
        'PID' => '562',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Lazaro Cardenas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '181',
        'PID' => '564',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Ensenada',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '182',
        'PID' => '565',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Manzanillo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '183',
        'PID' => '566',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Veracruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '184',
        'PID' => '567',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Acapulco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '185',
        'PID' => '570',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Cabo San Lucas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '186',
        'PID' => '571',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Cayo Arcas Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '187',
        'PID' => '572',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Campeche',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '188',
        'PID' => '573',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Ciudad Del Carmen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '189',
        'PID' => '576',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Frontera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '190',
        'PID' => '577',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Isla San Marcos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '191',
        'PID' => '578',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'La Paz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '192',
        'PID' => '580',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Minatitlan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '193',
        'PID' => '582',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Nanchital',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '194',
        'PID' => '585',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto Penasco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '195',
        'PID' => '586',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Pichilingue',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '196',
        'PID' => '587',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto Escondido',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '197',
        'PID' => '588',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto Vallarta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '198',
        'PID' => '591',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Rosarito Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '199',
        'PID' => '592',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Salina Cruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '200',
        'PID' => '593',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'San Juan De La Costa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '201',
        'PID' => '594',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Santa Rosalia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '202',
        'PID' => '595',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'San Carlos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '203',
        'PID' => '596',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Santa Maria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '204',
        'PID' => '597',
        'region_id' => '5',
        'country_id' => '148',
        'name' => 'Puerto De Tampico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '205',
        'PID' => '601',
        'region_id' => '5',
        'country_id' => '149',
        'name' => 'Bluefields',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '206',
        'PID' => '602',
        'region_id' => '5',
        'country_id' => '149',
        'name' => 'Corinto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '207',
        'PID' => '604',
        'region_id' => '5',
        'country_id' => '149',
        'name' => 'El Rama Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '208',
        'PID' => '605',
        'region_id' => '5',
        'country_id' => '149',
        'name' => 'Puerto Cabezas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '209',
        'PID' => '608',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Almirante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '210',
        'PID' => '609',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Balboa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '211',
        'PID' => '610',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'El Puerto De Bocas Del Toro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '212',
        'PID' => '611',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Charco Azul',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '213',
        'PID' => '612',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Colon Container Terminal ',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '214',
        'PID' => '614',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Chiriqui Grande',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '215',
        'PID' => '615',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Manzanillo International Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '216',
        'PID' => '617',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Panama port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '217',
        'PID' => '618',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Pedregal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '218',
        'PID' => '620',
        'region_id' => '5',
        'country_id' => '150',
        'name' => 'Vacamonte',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '219',
        'PID' => '622',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Halifax',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '220',
        'PID' => '623',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Alliford Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '221',
        'PID' => '625',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Amherstburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '222',
        'PID' => '628',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Baie-Comeau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '223',
        'PID' => '629',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Bamberton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '224',
        'PID' => '635',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Campbellton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '225',
        'PID' => '638',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Caraquet',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '226',
        'PID' => '639',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Carbonear',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '227',
        'PID' => '640',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Cardinal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '228',
        'PID' => '644',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Dalhousie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '229',
        'PID' => '645',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Westshore Terminals (Delta)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '230',
        'PID' => '650',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Gaspe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '231',
        'PID' => '652',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Hamilton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '232',
        'PID' => '653',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Hantsport Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '233',
        'PID' => '661',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Les Mechins Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '234',
        'PID' => '663',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Mahone Bay Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '235',
        'PID' => '665',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Marathon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '236',
        'PID' => '669',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Nanaimo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '237',
        'PID' => '677',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Penetanguishene',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '238',
        'PID' => '678',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Pictou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '239',
        'PID' => '681',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Alberni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '240',
        'PID' => '685',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Quatsino Sound Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '241',
        'PID' => '687',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Richmond',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '242',
        'PID' => '688',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port North Fraser',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '243',
        'PID' => '689',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Saguenay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '244',
        'PID' => '691',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Canaport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '245',
        'PID' => '692',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Sainte-Anne-des-Monts Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '246',
        'PID' => '695',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Sarnia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '247',
        'PID' => '696',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Saulte Ste Marie Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '248',
        'PID' => '697',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Sept-Iles',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '249',
        'PID' => '698',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Shediac',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '250',
        'PID' => '702',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Tahsis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '251',
        'PID' => '708',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Welland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '252',
        'PID' => '709',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Weymouth Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '253',
        'PID' => '710',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Yaku Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '254',
        'PID' => '711',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Cartier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '255',
        'PID' => '712',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Prince Rupert',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '256',
        'PID' => '714',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Argentia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '257',
        'PID' => '716',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Becancour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '258',
        'PID' => '717',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Bella Coola',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '259',
        'PID' => '720',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Blanc-Sablon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '260',
        'PID' => '725',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Chemainus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '261',
        'PID' => '730',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Clarkson',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '262',
        'PID' => '732',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Digby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '263',
        'PID' => '736',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Goderich',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '264',
        'PID' => '737',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Gold River',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '265',
        'PID' => '739',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Harbour Grace',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '266',
        'PID' => '742',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Kingsville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '267',
        'PID' => '743',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Kitimat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '268',
        'PID' => '746',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Little Narrows Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '269',
        'PID' => '747',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Liverpool',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '270',
        'PID' => '752',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Mayne Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '271',
        'PID' => '754',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Michipicoten Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '272',
        'PID' => '757',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Oshawa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '273',
        'PID' => '758',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Clements',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '274',
        'PID' => '759',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Colborne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '275',
        'PID' => '760',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Credit',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '276',
        'PID' => '761',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Dalhousie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '277',
        'PID' => '762',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Hardy',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '278',
        'PID' => '764',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Hastings',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '279',
        'PID' => '765',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Hawkesbury',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '280',
        'PID' => '766',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Hope Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '281',
        'PID' => '767',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Quebec',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '282',
        'PID' => '771',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Shippegan Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '283',
        'PID' => '775',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Sorel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '284',
        'PID' => '779',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Squamish',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '285',
        'PID' => '781',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Thorold',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '286',
        'PID' => '782',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Thunder Bay Port Authority',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '287',
        'PID' => '788',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Toronto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '288',
        'PID' => '789',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Vancouver',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '289',
        'PID' => '794',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Bridgewater',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '290',
        'PID' => '798',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Buctouche Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '291',
        'PID' => '800',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Collingwood',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '292',
        'PID' => '801',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Come By Chance',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '293',
        'PID' => '804',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Corner Brook',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '294',
        'PID' => '805',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Cornwall',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '295',
        'PID' => '808',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Cowichan Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '296',
        'PID' => '809',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Crofton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '297',
        'PID' => '815',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Havre St Pierre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '298',
        'PID' => '816',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Heron Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '299',
        'PID' => '825',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Midland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '300',
        'PID' => '826',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Mont Louis Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '301',
        'PID' => '827',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Montague Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '302',
        'PID' => '828',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Montreal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '303',
        'PID' => '830',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Newcastle Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '304',
        'PID' => '834',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Mellon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '305',
        'PID' => '836',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Stanley',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '306',
        'PID' => '837',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Port Weller',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '307',
        'PID' => '839',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Powell River',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '308',
        'PID' => '840',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Prescott',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '309',
        'PID' => '841',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Prince Rupert Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '310',
        'PID' => '843',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Queen Charlotte Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '311',
        'PID' => '844',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Riviere du Loup Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '312',
        'PID' => '845',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'St. Andrews',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '313',
        'PID' => '847',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'St. Catharines',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '314',
        'PID' => '848',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'St. John\'s',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '315',
        'PID' => '850',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Stephenville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '316',
        'PID' => '851',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Stewart',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '317',
        'PID' => '856',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Trois Rivieres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '318',
        'PID' => '859',
        'region_id' => '6',
        'country_id' => '151',
        'name' => 'Victoria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '319',
        'PID' => '863',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Aasiaat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '320',
        'PID' => '865',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Ilulissat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '321',
        'PID' => '866',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Kangilinnguit',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '322',
        'PID' => '867',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Maniitsoq',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '323',
        'PID' => '868',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Nanortalik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '324',
        'PID' => '869',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Narsaq',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '325',
        'PID' => '873',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Sisimiut',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '326',
        'PID' => '876',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Ammassalik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '327',
        'PID' => '878',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Narssarssuaq',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '328',
        'PID' => '880',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Nuuk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '329',
        'PID' => '884',
        'region_id' => '6',
        'country_id' => '152',
        'name' => 'Qeqertarsuaq',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '330',
        'PID' => '885',
        'region_id' => '6',
        'country_id' => '153',
        'name' => 'Miquelon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '331',
        'PID' => '894',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Alexandria Bay, NY',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '332',
        'PID' => '913',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Auke Bay Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '333',
        'PID' => '1024',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Davenport, IL',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '334',
        'PID' => '1083',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Grand Marais, MN',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '335',
        'PID' => '1107',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Hoonah, AK',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '336',
        'PID' => '1136',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Kaskaskia Regional Port Evansville, IL',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '337',
        'PID' => '1167',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Lake Charles, LA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '338',
        'PID' => '1169',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Lemont, IL',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '339',
        'PID' => '1173',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Long Beach, CA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '340',
        'PID' => '1175',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'LOOP Terminal Metairie, LA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '341',
        'PID' => '1185',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Mackinac Island, MI',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '342',
        'PID' => '1211',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Morehead City, NC',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '343',
        'PID' => '1238',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'New Orleans, LA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '344',
        'PID' => '1304',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Point Arena, CA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '345',
        'PID' => '1312',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Port Everglades, FL',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '346',
        'PID' => '1323',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Port of Alliance',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '347',
        'PID' => '1333',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Port Wing, WI',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '348',
        'PID' => '1369',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'San Francisco, CA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '349',
        'PID' => '1376',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Santa Cruz, CA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '350',
        'PID' => '1377',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Sault Ste Marie, MI',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '351',
        'PID' => '1389',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Shell Oil Terminal Martinez, CA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '352',
        'PID' => '1397',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Solomons Island, MD',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '353',
        'PID' => '1401',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'South Harpswell, ME',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '354',
        'PID' => '1425',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Tenakee Springs, AK',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '355',
        'PID' => '1427',
        'region_id' => '6',
        'country_id' => '154',
        'name' => 'Texas City, TX',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '356',
        'PID' => '1480',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Bahia Blanca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '357',
        'PID' => '1482',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Buenos Aires',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '358',
        'PID' => '1487',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Camarones',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '359',
        'PID' => '1488',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Campana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '360',
        'PID' => '1489',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Comodoro Rivadavia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '361',
        'PID' => '1490',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Concepcion del Uruguay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '362',
        'PID' => '1493',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Diamante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '363',
        'PID' => '1495',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Formosa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '364',
        'PID' => '1496',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'General Lagos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '365',
        'PID' => '1498',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Ingeniero Buitrango',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '366',
        'PID' => '1499',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'La Plata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '367',
        'PID' => '1500',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Mar del Plata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '368',
        'PID' => '1503',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Belgrano ',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '369',
        'PID' => '1504',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Coronel Rosales',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '370',
        'PID' => '1505',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Deseado',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '371',
        'PID' => '1506',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Galvan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '372',
        'PID' => '1507',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Ingeniero White',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '373',
        'PID' => '1508',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Madryn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '374',
        'PID' => '1509',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Martins',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '375',
        'PID' => '1511',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Parana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '376',
        'PID' => '1513',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Rosario Ente Administrador (ENAPRO)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '377',
        'PID' => '1514',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Puerto Santa Cruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '378',
        'PID' => '1515',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Punta Colorada',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '379',
        'PID' => '1518',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Ramallo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '380',
        'PID' => '1519',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Rawson',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '381',
        'PID' => '1520',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Rio Cullen Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '382',
        'PID' => '1522',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Rio Grande',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '383',
        'PID' => '1523',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'San Antonio Oeste',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '384',
        'PID' => '1526',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'San Nicolas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '385',
        'PID' => '1527',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'San Pedro USA',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '386',
        'PID' => '1528',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'San Sebastian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '387',
        'PID' => '1529',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Santa Fe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '388',
        'PID' => '1530',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Ushuaia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '389',
        'PID' => '1531',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Villa Constitucion',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '390',
        'PID' => '1532',
        'region_id' => '7',
        'country_id' => '155',
        'name' => 'Zarate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '391',
        'PID' => '1534',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Altamira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '392',
        'PID' => '1536',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Angra dos Reis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '393',
        'PID' => '1540',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Aratu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '394',
        'PID' => '1541',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Belem',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '395',
        'PID' => '1542',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Cabedelo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '396',
        'PID' => '1550',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Gebig',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '397',
        'PID' => '1551',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Guaiba Island Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '398',
        'PID' => '1552',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Guamare Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '399',
        'PID' => '1553',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Humaita',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '400',
        'PID' => '1555',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Imbituba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '401',
        'PID' => '1556',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Ipojuca Suape Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '402',
        'PID' => '1558',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Itaguai Sepetiba Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '403',
        'PID' => '1560',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Itajai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '404',
        'PID' => '1561',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Itaqui',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '405',
        'PID' => '1562',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Laguna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '406',
        'PID' => '1563',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Landaria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '407',
        'PID' => '1566',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Madre de Deus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '408',
        'PID' => '1568',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Maraba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '409',
        'PID' => '1569',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Miramar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '410',
        'PID' => '1570',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Miramar Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '411',
        'PID' => '1573',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Natal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '412',
        'PID' => '1574',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Navegantes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '413',
        'PID' => '1575',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Niteroi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '414',
        'PID' => '1577',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Paranagua',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '415',
        'PID' => '1579',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Pelotas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '416',
        'PID' => '1580',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Ponta da Madeira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '417',
        'PID' => '1582',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Porto Agropecuaria Norte',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '418',
        'PID' => '1583',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Porto Alegre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '419',
        'PID' => '1584',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Porto Murtinho',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '420',
        'PID' => '1587',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Portocel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '421',
        'PID' => '1590',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Recife',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '422',
        'PID' => '1591',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Regencia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '423',
        'PID' => '1592',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Rio de Janeiro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '424',
        'PID' => '1596',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Santa Clara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '425',
        'PID' => '1598',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Santarem',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '426',
        'PID' => '1599',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Santos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '427',
        'PID' => '1600',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Santos Alemoa Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '428',
        'PID' => '1601',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Sao Cristovao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '429',
        'PID' => '1603',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Sao Francisco do Sul Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '430',
        'PID' => '1604',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Sao Sebastiao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '431',
        'PID' => '1605',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Sao Sebastiao Admiral Barroso Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '432',
        'PID' => '1606',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Tabatinga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '433',
        'PID' => '1608',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Tramandai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '434',
        'PID' => '1609',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Tubarao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '435',
        'PID' => '1611',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Usiba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '436',
        'PID' => '1612',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Vila do Conde',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '437',
        'PID' => '1613',
        'region_id' => '7',
        'country_id' => '157',
        'name' => 'Vitoria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '438',
        'PID' => '1615',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Antofagasta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '439',
        'PID' => '1617',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Cabo Negro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '440',
        'PID' => '1620',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Caleta Clarencia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '441',
        'PID' => '1624',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Coquimbo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '442',
        'PID' => '1625',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Coronel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '443',
        'PID' => '1626',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Easter Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '444',
        'PID' => '1627',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Empresa Portuaria Valparaiso',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '445',
        'PID' => '1631',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Huasco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '446',
        'PID' => '1632',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Iquique',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '447',
        'PID' => '1633',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Las Salinas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '448',
        'PID' => '1634',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Lenadura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '449',
        'PID' => '1635',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Lirquen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '450',
        'PID' => '1636',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Lota',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '451',
        'PID' => '1637',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Mejillones',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '452',
        'PID' => '1638',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Patillos Cove',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '453',
        'PID' => '1640',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Port Williams',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '454',
        'PID' => '1642',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Puerto Chacabuco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '455',
        'PID' => '1643',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Puerto Montt',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '456',
        'PID' => '1644',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Puerto Natales',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '457',
        'PID' => '1647',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Punta Arenas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '458',
        'PID' => '1653',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'San Antonio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '459',
        'PID' => '1654',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'San Gregorio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '460',
        'PID' => '1655',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'San Vicente',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '461',
        'PID' => '1656',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Talcahuano',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '462',
        'PID' => '1657',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Taltal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '463',
        'PID' => '1658',
        'region_id' => '7',
        'country_id' => '158',
        'name' => 'Tocopilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '464',
        'PID' => '1660',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Palermo Port Society',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '465',
        'PID' => '1661',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Barranquilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '466',
        'PID' => '1663',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Cartagena',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '467',
        'PID' => '1665',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Covenas Offshore Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '468',
        'PID' => '1666',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Mamonal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '469',
        'PID' => '1667',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Muelles El Bosque Terminal Maritimo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '470',
        'PID' => '1668',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Pozos Colorados',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '471',
        'PID' => '1669',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Puerto Bolivar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '472',
        'PID' => '1671',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Santa Marta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '473',
        'PID' => '1673',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Tumaco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '474',
        'PID' => '1674',
        'region_id' => '7',
        'country_id' => '159',
        'name' => 'Turbo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '475',
        'PID' => '1676',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Esmeraldas Balao Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '476',
        'PID' => '1677',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Portuaria de Esmeraldas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '477',
        'PID' => '1678',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Esmeraldas Tepre Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '478',
        'PID' => '1679',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Guayaquil',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '479',
        'PID' => '1681',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Manta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '480',
        'PID' => '1682',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'Puerto Bolivar Ecuador',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '481',
        'PID' => '1683',
        'region_id' => '7',
        'country_id' => '160',
        'name' => 'San Lorenzo Ecuador',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '482',
        'PID' => '1684',
        'region_id' => '7',
        'country_id' => '161',
        'name' => 'Chartres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '483',
        'PID' => '1687',
        'region_id' => '7',
        'country_id' => '161',
        'name' => 'Port Albemarle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '484',
        'PID' => '1689',
        'region_id' => '7',
        'country_id' => '161',
        'name' => 'Port Stephens',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '485',
        'PID' => '1690',
        'region_id' => '7',
        'country_id' => '161',
        'name' => 'Stanley Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '486',
        'PID' => '1692',
        'region_id' => '7',
        'country_id' => '163',
        'name' => 'Degrad Des Cannes (Cayenne)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '487',
        'PID' => '1695',
        'region_id' => '7',
        'country_id' => '163',
        'name' => 'St Laurent Du Maroni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '488',
        'PID' => '1697',
        'region_id' => '7',
        'country_id' => '165',
        'name' => 'Coverden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '489',
        'PID' => '1698',
        'region_id' => '7',
        'country_id' => '165',
        'name' => 'George Town',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '490',
        'PID' => '1700',
        'region_id' => '7',
        'country_id' => '165',
        'name' => 'Linden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '491',
        'PID' => '1701',
        'region_id' => '7',
        'country_id' => '165',
        'name' => 'New Amsterdam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '492',
        'PID' => '1702',
        'region_id' => '7',
        'country_id' => '167',
        'name' => 'Asuncion Puerto De Ita Enramada',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '493',
        'PID' => '1703',
        'region_id' => '7',
        'country_id' => '167',
        'name' => 'Pilar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '494',
        'PID' => '1704',
        'region_id' => '7',
        'country_id' => '167',
        'name' => 'Puerto De Presidente Franco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '495',
        'PID' => '1705',
        'region_id' => '7',
        'country_id' => '167',
        'name' => 'Salto Del Guaira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '496',
        'PID' => '1706',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Ancon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '497',
        'PID' => '1709',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Cabo Blanco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '498',
        'PID' => '1710',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Callao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '499',
        'PID' => '1711',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Chancay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '500',
        'PID' => '1713',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Coishco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '501',
        'PID' => '1716',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'General San Martin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '502',
        'PID' => '1719',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Ilo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '503',
        'PID' => '1720',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Iquitos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '504',
        'PID' => '1721',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'La Pampilla Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '505',
        'PID' => '1722',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Lobitos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '506',
        'PID' => '1724',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Matarani',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '507',
        'PID' => '1727',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Paita',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '508',
        'PID' => '1729',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Pimentel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '509',
        'PID' => '1731',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Puerto Chicama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '510',
        'PID' => '1732',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Salaverry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '511',
        'PID' => '1736',
        'region_id' => '7',
        'country_id' => '169',
        'name' => 'Talara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '512',
        'PID' => '1738',
        'region_id' => '7',
        'country_id' => '171',
        'name' => 'Grytviken',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '513',
        'PID' => '1739',
        'region_id' => '7',
        'country_id' => '173',
        'name' => 'Nieuw Nickerie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '514',
        'PID' => '1740',
        'region_id' => '7',
        'country_id' => '173',
        'name' => 'Paramaribo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '515',
        'PID' => '1741',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Colonia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '516',
        'PID' => '1742',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Fray Bentos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '517',
        'PID' => '1743',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Jose Ignacio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '518',
        'PID' => '1745',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'La Paloma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '519',
        'PID' => '1746',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Montevideo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '520',
        'PID' => '1747',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Nueva Palmira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '521',
        'PID' => '1748',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Paysandu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '522',
        'PID' => '1749',
        'region_id' => '7',
        'country_id' => '175',
        'name' => 'Punta del Este',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '523',
        'PID' => '1753',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Bachaquero',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '524',
        'PID' => '1755',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Caripito',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '525',
        'PID' => '1756',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Carupano',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '526',
        'PID' => '1757',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Ciudad Bolivar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '527',
        'PID' => '1758',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Cristobal Colon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '528',
        'PID' => '1760',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'El Guamache',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '529',
        'PID' => '1762',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'El Palito Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '530',
        'PID' => '1763',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'El Tablazo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '531',
        'PID' => '1764',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Guanta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '532',
        'PID' => '1765',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Guiria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '533',
        'PID' => '1767',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Jose Petroterminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '534',
        'PID' => '1769',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Jose Sincor Jose Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '535',
        'PID' => '1770',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'La Guaira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '536',
        'PID' => '1771',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'La Salina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '537',
        'PID' => '1772',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Las Piedras',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '538',
        'PID' => '1773',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Los Puertos de Altagracia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '539',
        'PID' => '1774',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Maracaibo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '540',
        'PID' => '1775',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Matanzas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '541',
        'PID' => '1780',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto Borburata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '542',
        'PID' => '1781',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto Cabello',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '543',
        'PID' => '1782',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto de Hierro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '544',
        'PID' => '1783',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto La Cruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '545',
        'PID' => '1784',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto Miranda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '546',
        'PID' => '1785',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Puerto Ordaz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '547',
        'PID' => '1786',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Punta Cardon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '548',
        'PID' => '1787',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Punta de Palmas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '549',
        'PID' => '1788',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Punta Piedras',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '550',
        'PID' => '1791',
        'region_id' => '7',
        'country_id' => '177',
        'name' => 'Sucre Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '551',
        'PID' => '1795',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Basuo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '552',
        'PID' => '1796',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Bayuquan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '553',
        'PID' => '1798',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Beihai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '554',
        'PID' => '1799',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Beilun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '555',
        'PID' => '1803',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Changsha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '556',
        'PID' => '1804',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Changshu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '557',
        'PID' => '1805',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Changzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '558',
        'PID' => '1807',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Chiwan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '559',
        'PID' => '1811',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Chuansha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '560',
        'PID' => '1813',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Dalian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '561',
        'PID' => '1814',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Dandong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '562',
        'PID' => '1817',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Dongshan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '563',
        'PID' => '1821',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Fangcheng',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '564',
        'PID' => '1828',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Fuzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '565',
        'PID' => '1829',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Ganzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '566',
        'PID' => '1830',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Guangzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '567',
        'PID' => '1831',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Guigang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '568',
        'PID' => '1834',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Haikou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '569',
        'PID' => '1835',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Haimen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '570',
        'PID' => '1836',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Hangzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '571',
        'PID' => '1846',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Huangdao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '572',
        'PID' => '1848',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Huangpu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '573',
        'PID' => '1849',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Huangshi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '574',
        'PID' => '1850',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Huizhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '575',
        'PID' => '1855',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Jiangyin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '576',
        'PID' => '1864',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Lanshan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '577',
        'PID' => '1866',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Lianyungang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '578',
        'PID' => '1871',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Lufeng Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '579',
        'PID' => '1876',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Nanjing',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '580',
        'PID' => '1878',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Nansha Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '581',
        'PID' => '1879',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Nantong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '582',
        'PID' => '1880',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Ningbo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '583',
        'PID' => '1881',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Penglai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '584',
        'PID' => '1884',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Qingdao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '585',
        'PID' => '1886',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Qinhuangdao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '586',
        'PID' => '1887',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Qinzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '587',
        'PID' => '1888',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Quanzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '588',
        'PID' => '1889',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Ranlishan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '589',
        'PID' => '1890',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Rizhao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '590',
        'PID' => '1895',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Sanya',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '591',
        'PID' => '1897',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Shanghai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '592',
        'PID' => '1898',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Shantou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '593',
        'PID' => '1899',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Shanwei',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '594',
        'PID' => '1900',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Shekou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '595',
        'PID' => '1903',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Shui Dong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '596',
        'PID' => '1907',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Taicang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '597',
        'PID' => '1908',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Taiping',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '598',
        'PID' => '1911',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Tangshan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '599',
        'PID' => '1916',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Tongshan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '600',
        'PID' => '1917',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Wanxian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '601',
        'PID' => '1919',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Wenzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '602',
        'PID' => '1922',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Wujiang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '603',
        'PID' => '1926',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Xiamen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '604',
        'PID' => '1935',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Xiuyu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '605',
        'PID' => '1939',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yangpu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '606',
        'PID' => '1940',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yangzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '607',
        'PID' => '1941',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yantai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '608',
        'PID' => '1942',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yantian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '609',
        'PID' => '1945',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yingkou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '610',
        'PID' => '1948',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yuanjiang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '611',
        'PID' => '1949',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Yueyang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '612',
        'PID' => '1951',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhangjiagang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '613',
        'PID' => '1952',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhangzhou',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '614',
        'PID' => '1953',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhanjiang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '615',
        'PID' => '1955',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhapu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '616',
        'PID' => '1956',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhenjiang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '617',
        'PID' => '1958',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhongshan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '618',
        'PID' => '1961',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhoushan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '619',
        'PID' => '1962',
        'region_id' => '8',
        'country_id' => '179',
        'name' => 'Zhuhai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '620',
        'PID' => '1965',
        'region_id' => '8',
        'country_id' => '162',
        'name' => 'Kwai Chung Hongkong International Terminals',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '621',
        'PID' => '1966',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Abashiri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '622',
        'PID' => '1967',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Aioi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '623',
        'PID' => '1968',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Aki Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '624',
        'PID' => '1972',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Amagasaki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '625',
        'PID' => '1976',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Asahi Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '626',
        'PID' => '1979',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Beppu Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '627',
        'PID' => '1982',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Choshi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '628',
        'PID' => '1985',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Fukui',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '629',
        'PID' => '1987',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Fukuyama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '630',
        'PID' => '1988',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Funabashi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '631',
        'PID' => '1997',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hachinohe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '632',
        'PID' => '1999',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hakata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '633',
        'PID' => '2000',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hakodate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '634',
        'PID' => '2004',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hamamatsu Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '635',
        'PID' => '2005',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hannan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '636',
        'PID' => '2007',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Heigun-shima Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '637',
        'PID' => '2009',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Higashi-Harima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '638',
        'PID' => '2011',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Higashikushira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '639',
        'PID' => '2012',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hikari Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '640',
        'PID' => '2013',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Himeji',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '641',
        'PID' => '2017',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hirohata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '642',
        'PID' => '2018',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hiroshima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '643',
        'PID' => '2019',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hitachi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '644',
        'PID' => '2020',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hitachinaka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '645',
        'PID' => '2021',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hoshihara Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '646',
        'PID' => '2022',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Hososhima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '647',
        'PID' => '2025',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Imari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '648',
        'PID' => '2026',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Innoshima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '649',
        'PID' => '2027',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Ishigaki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '650',
        'PID' => '2028',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Ishikariwan Bay New Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '651',
        'PID' => '2029',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Ishinomaki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '652',
        'PID' => '2043',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kagoshima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '653',
        'PID' => '2046',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kakogawa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '654',
        'PID' => '2047',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kamaishi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '655',
        'PID' => '2048',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kami Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '656',
        'PID' => '2050',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kanazawa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '657',
        'PID' => '2051',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kanda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '658',
        'PID' => '2054',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Karatsu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '659',
        'PID' => '2055',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kasaoka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '660',
        'PID' => '2056',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kashima Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '661',
        'PID' => '2058',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Katsuura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '662',
        'PID' => '2062',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kiire',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '663',
        'PID' => '2063',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kikuma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '664',
        'PID' => '2064',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kinuura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '665',
        'PID' => '2065',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kinwan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '666',
        'PID' => '2070',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kobe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '667',
        'PID' => '2075',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Komatsujima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '668',
        'PID' => '2077',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kosai Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '669',
        'PID' => '2079',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kudamatsu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '670',
        'PID' => '2084',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kure',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '671',
        'PID' => '2086',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Kushiro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '672',
        'PID' => '2091',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Matsusaka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '673',
        'PID' => '2092',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Matsushima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '674',
        'PID' => '2093',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Matsuura Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '675',
        'PID' => '2094',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Matsuyama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '676',
        'PID' => '2095',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Mega',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '677',
        'PID' => '2096',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Miike',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '678',
        'PID' => '2098',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Minamata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '679',
        'PID' => '2106',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Mishima-Kawanoe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '680',
        'PID' => '2109',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Mitsukojima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '681',
        'PID' => '2110',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Miura Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '682',
        'PID' => '2112',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Miyako',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '683',
        'PID' => '2114',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Miyazu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '684',
        'PID' => '2119',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Muroto Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '685',
        'PID' => '2120',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Mutsu Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '686',
        'PID' => '2122',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Nagasaki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '687',
        'PID' => '2126',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Naha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '688',
        'PID' => '2130',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Namikata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '689',
        'PID' => '2133',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Naoshima',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '690',
        'PID' => '2139',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Niihama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '691',
        'PID' => '2142',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Nishinoomote Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '692',
        'PID' => '2150',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Ofunato',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '693',
        'PID' => '2153',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Oiso Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '694',
        'PID' => '2157',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Omaezaki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '695',
        'PID' => '2162',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Onahama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '696',
        'PID' => '2163',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Onoda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '697',
        'PID' => '2165',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Osaka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '698',
        'PID' => '2167',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Otaru',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '699',
        'PID' => '2174',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sado Island Ryotsu Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '700',
        'PID' => '2175',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Saganoseki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '701',
        'PID' => '2176',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Saiki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '702',
        'PID' => '2177',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sakai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '703',
        'PID' => '2179',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sakaiminato',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '704',
        'PID' => '2183',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sasebo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '705',
        'PID' => '2184',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sendai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '706',
        'PID' => '2187',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Shikama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '707',
        'PID' => '2191',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Shimanto Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '708',
        'PID' => '2194',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Shimonoseki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '709',
        'PID' => '2196',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Shingu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '710',
        'PID' => '2200',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Sumoto Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '711',
        'PID' => '2203',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tachibana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '712',
        'PID' => '2204',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tagonoura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '713',
        'PID' => '2205',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tahara Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '714',
        'PID' => '2206',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Takamatsu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '715',
        'PID' => '2208',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Takuma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '716',
        'PID' => '2210',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tanabe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '717',
        'PID' => '2214',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Toba Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '718',
        'PID' => '2215',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tokachi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '719',
        'PID' => '2216',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tokura Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '720',
        'PID' => '2217',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tokuyama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '721',
        'PID' => '2219',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tomakomai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '722',
        'PID' => '2222',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Tonda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '723',
        'PID' => '2237',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Usuki Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '724',
        'PID' => '2241',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Wakkanai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '725',
        'PID' => '2246',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Yanai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '726',
        'PID' => '2250',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Yokkaichi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '727',
        'PID' => '2251',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Yokohama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '728',
        'PID' => '2252',
        'region_id' => '8',
        'country_id' => '164',
        'name' => 'Yokosuka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '729',
        'PID' => '2257',
        'region_id' => '8',
        'country_id' => '166',
        'name' => 'Chongjin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '730',
        'PID' => '2259',
        'region_id' => '8',
        'country_id' => '166',
        'name' => 'Hungnam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '731',
        'PID' => '2260',
        'region_id' => '8',
        'country_id' => '166',
        'name' => 'Nampo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '732',
        'PID' => '2261',
        'region_id' => '8',
        'country_id' => '166',
        'name' => 'Senbong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '733',
        'PID' => '2264',
        'region_id' => '8',
        'country_id' => '166',
        'name' => 'Wonsan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '734',
        'PID' => '2266',
        'region_id' => '8',
        'country_id' => '168',
        'name' => 'Daesan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '735',
        'PID' => '2273',
        'region_id' => '8',
        'country_id' => '168',
        'name' => 'Masan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '736',
        'PID' => '2274',
        'region_id' => '8',
        'country_id' => '168',
        'name' => 'Mokpo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '737',
        'PID' => '2276',
        'region_id' => '8',
        'country_id' => '168',
        'name' => 'Pohang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '738',
        'PID' => '2280',
        'region_id' => '8',
        'country_id' => '168',
        'name' => 'Ulsan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '739',
        'PID' => '2284',
        'region_id' => '8',
        'country_id' => '172',
        'name' => 'Kaohsiung',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '740',
        'PID' => '2285',
        'region_id' => '8',
        'country_id' => '172',
        'name' => 'Keelung',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '741',
        'PID' => '2288',
        'region_id' => '8',
        'country_id' => '172',
        'name' => 'Taipei',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '742',
        'PID' => '2289',
        'region_id' => '9',
        'country_id' => '174',
        'name' => 'Muara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '743',
        'PID' => '2292',
        'region_id' => '9',
        'country_id' => '178',
        'name' => 'Christmas Island Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '744',
        'PID' => '2293',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Amamapare',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '745',
        'PID' => '2294',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Ambon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '746',
        'PID' => '2295',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Ampenan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '747',
        'PID' => '2296',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Anyer Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '748',
        'PID' => '2297',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Ardjuna Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '749',
        'PID' => '2298',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Balikpapan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '750',
        'PID' => '2299',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Balongan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '751',
        'PID' => '2301',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Banjarmasin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '752',
        'PID' => '2302',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Banten',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '753',
        'PID' => '2305',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bau-Bau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '754',
        'PID' => '2306',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bekapai Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '755',
        'PID' => '2307',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Belawan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '756',
        'PID' => '2308',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Belida Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '757',
        'PID' => '2309',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bengkalis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '758',
        'PID' => '2310',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bengkulu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '759',
        'PID' => '2311',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Benoa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '760',
        'PID' => '2315',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bima Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '761',
        'PID' => '2318',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bitung',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '762',
        'PID' => '2319',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Blang Lancang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '763',
        'PID' => '2322',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Buatan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '764',
        'PID' => '2323',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bula',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '765',
        'PID' => '2324',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Bunyu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '766',
        'PID' => '2325',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Celukan Bawang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '767',
        'PID' => '2327',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Cirebon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '768',
        'PID' => '2329',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Dabo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '769',
        'PID' => '2330',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Donggala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '770',
        'PID' => '2331',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Dumai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '771',
        'PID' => '2332',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Ende',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '772',
        'PID' => '2336',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Gorontalo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '773',
        'PID' => '2337',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Gresik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '774',
        'PID' => '2340',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Jakarta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '775',
        'PID' => '2342',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Jayapura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '776',
        'PID' => '2346',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kalimantan North Pulau Laut Coal Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '777',
        'PID' => '2348',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kendari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '778',
        'PID' => '2350',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kijang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '779',
        'PID' => '2351',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kota Baru',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '780',
        'PID' => '2354',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kuala Kapuas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '781',
        'PID' => '2356',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kuala Tanjung',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '782',
        'PID' => '2357',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kumai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '783',
        'PID' => '2358',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Kupang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '784',
        'PID' => '2359',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Larantuka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '785',
        'PID' => '2362',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Lhoknga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '786',
        'PID' => '2363',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Lhokseumawe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '787',
        'PID' => '2366',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Makassar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '788',
        'PID' => '2368',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Malili',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '789',
        'PID' => '2369',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Malili Mangkasa Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '790',
        'PID' => '2370',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Manado',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '791',
        'PID' => '2372',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Maumere',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '792',
        'PID' => '2374',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Merauke',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '793',
        'PID' => '2376',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Muntok',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '794',
        'PID' => '2377',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Namlea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '795',
        'PID' => '2378',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Natuna Udang Natuna Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '796',
        'PID' => '2379',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Nunukan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '797',
        'PID' => '2380',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Palembang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '798',
        'PID' => '2382',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Panarukan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '799',
        'PID' => '2384',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pangkalan Susu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '800',
        'PID' => '2385',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Panjang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '801',
        'PID' => '2392',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pomala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '802',
        'PID' => '2393',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pontianak',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '803',
        'PID' => '2395',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Poso',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '804',
        'PID' => '2396',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Probolinggo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '805',
        'PID' => '2398',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pulang Pisau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '806',
        'PID' => '2399',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pulau Bukum',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '807',
        'PID' => '2400',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pulau Sambu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '808',
        'PID' => '2401',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Pulau Sebarok',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '809',
        'PID' => '2402',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Rengat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '810',
        'PID' => '2403',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sabang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '811',
        'PID' => '2404',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Salawati',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '812',
        'PID' => '2405',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Samarinda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '813',
        'PID' => '2407',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sampit',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '814',
        'PID' => '2408',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sangata Tanjung Bara Coal Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '815',
        'PID' => '2410',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Santan Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '816',
        'PID' => '2411',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sekupang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '817',
        'PID' => '2412',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Selat Panjang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '818',
        'PID' => '2414',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Senipah Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '819',
        'PID' => '2415',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sibolga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '820',
        'PID' => '2416',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Singkawang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '821',
        'PID' => '2418',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sorong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '822',
        'PID' => '2419',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sorong Kasim Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '823',
        'PID' => '2420',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Stagen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '824',
        'PID' => '2422',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Sungai Pakning',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '825',
        'PID' => '2423',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Surabaya',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '826',
        'PID' => '2424',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Surabaya Kalbut Situbondo Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '827',
        'PID' => '2426',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tahuna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '828',
        'PID' => '2427',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanah Merah',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '829',
        'PID' => '2429',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Balai Karimun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '830',
        'PID' => '2431',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Gerem',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '831',
        'PID' => '2433',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Pandan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '832',
        'PID' => '2434',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Pinang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '833',
        'PID' => '2436',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Sekong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '834',
        'PID' => '2437',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tanjung Uban',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '835',
        'PID' => '2439',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tegal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '836',
        'PID' => '2441',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Teluk Bayur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '837',
        'PID' => '2443',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Ternate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '838',
        'PID' => '2444',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Tubang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '839',
        'PID' => '2445',
        'region_id' => '9',
        'country_id' => '180',
        'name' => 'Waingapu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '840',
        'PID' => '2451',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Johor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '841',
        'PID' => '2452',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Kemaman Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '842',
        'PID' => '2458',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Kudat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '843',
        'PID' => '2463',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Malacca Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '844',
        'PID' => '2467',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Sepangar Bay Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '845',
        'PID' => '2470',
        'region_id' => '9',
        'country_id' => '181',
        'name' => 'Tanjung Pelepas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '846',
        'PID' => '2473',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Aparri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '847',
        'PID' => '2474',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Bacolod',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '848',
        'PID' => '2475',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Bais City',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '849',
        'PID' => '2480',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Borongan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '850',
        'PID' => '2482',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Bugo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '851',
        'PID' => '2483',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Butuan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '852',
        'PID' => '2484',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Cagayan de Oro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '853',
        'PID' => '2485',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Calapan Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '854',
        'PID' => '2487',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Catbalogan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '855',
        'PID' => '2488',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Cebu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '856',
        'PID' => '2490',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Cotabato',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '857',
        'PID' => '2493',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Danao Escalante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '858',
        'PID' => '2495',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Davao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '859',
        'PID' => '2497',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Dumaguete',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '860',
        'PID' => '2499',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'General Santos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '861',
        'PID' => '2501',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Iligan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '862',
        'PID' => '2502',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Iloilo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '863',
        'PID' => '2503',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Irene',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '864',
        'PID' => '2504',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Isabel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '865',
        'PID' => '2505',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Jimenez',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '866',
        'PID' => '2506',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Kalamansig',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '867',
        'PID' => '2507',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Larena',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '868',
        'PID' => '2508',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Lazi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '869',
        'PID' => '2511',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Maasin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '870',
        'PID' => '2512',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Manila',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '871',
        'PID' => '2513',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Masbate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '872',
        'PID' => '2514',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Masinloc',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '873',
        'PID' => '2515',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Mati',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '874',
        'PID' => '2517',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Ormoc',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '875',
        'PID' => '2520',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Palompon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '876',
        'PID' => '2522',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Puerto Princesa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '877',
        'PID' => '2523',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Pulupandan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '878',
        'PID' => '2528',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'San Vincente',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '879',
        'PID' => '2530',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Santa Cruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '880',
        'PID' => '2532',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Subic Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '881',
        'PID' => '2534',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Tabaco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '882',
        'PID' => '2535',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Tacloban',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '883',
        'PID' => '2536',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Tagbilaran',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '884',
        'PID' => '2539',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Virac',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '885',
        'PID' => '2540',
        'region_id' => '9',
        'country_id' => '182',
        'name' => 'Zamboanga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '886',
        'PID' => '2541',
        'region_id' => '9',
        'country_id' => '183',
        'name' => 'Singapore Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '887',
        'PID' => '2544',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Bangkok',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '888',
        'PID' => '2545',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Bangkok Modern Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '889',
        'PID' => '2548',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Erawan Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '890',
        'PID' => '2549',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Kantang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '891',
        'PID' => '2550',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Khanom',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '892',
        'PID' => '2551',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Koh Si Chang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '893',
        'PID' => '2552',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Krabi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '894',
        'PID' => '2553',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Laem Chabang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '895',
        'PID' => '2554',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Map Ta Phut',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '896',
        'PID' => '2556',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Phuket',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '897',
        'PID' => '2557',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Prachuap Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '898',
        'PID' => '2558',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Ranong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '899',
        'PID' => '2561',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Sattahip Comercial Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '900',
        'PID' => '2562',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Songkhla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '901',
        'PID' => '2563',
        'region_id' => '9',
        'country_id' => '184',
        'name' => 'Sriracha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '902',
        'PID' => '2564',
        'region_id' => '9',
        'country_id' => '185',
        'name' => 'Dili',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '903',
        'PID' => '2566',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Cai Mep SSA International Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '904',
        'PID' => '2567',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Cam Pha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '905',
        'PID' => '2570',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Da Nang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '906',
        'PID' => '2571',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Dai Hung',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '907',
        'PID' => '2573',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Hai Phong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '908',
        'PID' => '2577',
        'region_id' => '9',
        'country_id' => '186',
        'name' => 'Phu My',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '909',
        'PID' => '2581',
        'region_id' => '10',
        'country_id' => '187',
        'name' => 'Chittagong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '910',
        'PID' => '2583',
        'region_id' => '10',
        'country_id' => '187',
        'name' => 'Mongla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '911',
        'PID' => '2586',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Azhikkal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '912',
        'PID' => '2587',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Bedi Bunder',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '913',
        'PID' => '2588',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Belekeri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '914',
        'PID' => '2589',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Beypore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '915',
        'PID' => '2591',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Bhavnagar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '916',
        'PID' => '2593',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Blair Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '917',
        'PID' => '2594',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Calicut',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '918',
        'PID' => '2596',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Cannanore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '919',
        'PID' => '2597',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Chennai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '920',
        'PID' => '2599',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Cochin (Kochi)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '921',
        'PID' => '2600',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Coondapur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '922',
        'PID' => '2601',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Cuddalore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '923',
        'PID' => '2603',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Dahej',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '924',
        'PID' => '2605',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Dholera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '925',
        'PID' => '2606',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Ennore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '926',
        'PID' => '2609',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Gopalpur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '927',
        'PID' => '2615',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Kandla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '928',
        'PID' => '2616',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Karwar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '929',
        'PID' => '2620',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Machilipatnam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '930',
        'PID' => '2621',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Magdalla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '931',
        'PID' => '2623',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Mandvi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '932',
        'PID' => '2625',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Mangrol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '933',
        'PID' => '2628',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Mumbai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '934',
        'PID' => '2630',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Mundra',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '935',
        'PID' => '2631',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Nagapatinam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '936',
        'PID' => '2632',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Navlakhi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '937',
        'PID' => '2633',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Neendakara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '938',
        'PID' => '2634',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Nhava Sheva Jawaharlal Nehru',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '939',
        'PID' => '2636',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Okha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '940',
        'PID' => '2637',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Panaji',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '941',
        'PID' => '2638',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Paradip',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '942',
        'PID' => '2640',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Pondicherry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '943',
        'PID' => '2642',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Porbandar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '944',
        'PID' => '2643',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Ratnagiri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '945',
        'PID' => '2647',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Sikka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '946',
        'PID' => '2651',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Trivandrum',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '947',
        'PID' => '2652',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Tuticorin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '948',
        'PID' => '2654',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Uttan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '949',
        'PID' => '2655',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Vengurla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '950',
        'PID' => '2656',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Veraval',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '951',
        'PID' => '2657',
        'region_id' => '10',
        'country_id' => '188',
        'name' => 'Visakhapatnam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '952',
        'PID' => '2660',
        'region_id' => '10',
        'country_id' => '189',
        'name' => 'Male',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '953',
        'PID' => '2661',
        'region_id' => '10',
        'country_id' => '190',
        'name' => 'Bassein',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '954',
        'PID' => '2662',
        'region_id' => '10',
        'country_id' => '190',
        'name' => 'Moulmein',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '955',
        'PID' => '2663',
        'region_id' => '10',
        'country_id' => '190',
        'name' => 'Sittwe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '956',
        'PID' => '2664',
        'region_id' => '10',
        'country_id' => '190',
        'name' => 'Thilawa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '957',
        'PID' => '2668',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Gwadar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '958',
        'PID' => '2669',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Karachi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '959',
        'PID' => '2670',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Karachi Hutchison Ports Pakistan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '960',
        'PID' => '2674',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Muhammad Bin Qasim',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '961',
        'PID' => '2677',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Pishukan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '962',
        'PID' => '2678',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Shah Bandar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '963',
        'PID' => '2679',
        'region_id' => '10',
        'country_id' => '191',
        'name' => 'Surbandar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '964',
        'PID' => '2680',
        'region_id' => '10',
        'country_id' => '192',
        'name' => 'Colombo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '965',
        'PID' => '2681',
        'region_id' => '10',
        'country_id' => '192',
        'name' => 'Galle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '966',
        'PID' => '2682',
        'region_id' => '10',
        'country_id' => '192',
        'name' => 'Kankasanturai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '967',
        'PID' => '2683',
        'region_id' => '10',
        'country_id' => '192',
        'name' => 'Trincomalee',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '968',
        'PID' => '2685',
        'region_id' => '11',
        'country_id' => '194',
        'name' => 'Mina Salman',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '969',
        'PID' => '2687',
        'region_id' => '11',
        'country_id' => '195',
        'name' => 'Dhekelia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '970',
        'PID' => '2688',
        'region_id' => '11',
        'country_id' => '195',
        'name' => 'Famagusta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '971',
        'PID' => '2690',
        'region_id' => '11',
        'country_id' => '195',
        'name' => 'Limassol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '972',
        'PID' => '2691',
        'region_id' => '11',
        'country_id' => '196',
        'name' => 'Batumi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '973',
        'PID' => '2692',
        'region_id' => '11',
        'country_id' => '196',
        'name' => 'Poti',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '974',
        'PID' => '2693',
        'region_id' => '11',
        'country_id' => '196',
        'name' => 'Sukhumi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '975',
        'PID' => '2694',
        'region_id' => '11',
        'country_id' => '196',
        'name' => 'Supsa Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '976',
        'PID' => '2696',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Amirabad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '977',
        'PID' => '2699',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Bandar Abbas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '978',
        'PID' => '2704',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Bushehr',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '979',
        'PID' => '2706',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Darak',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '980',
        'PID' => '2714',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Khorramshahr',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '981',
        'PID' => '2717',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Konarak Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '982',
        'PID' => '2726',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Ramchah',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '983',
        'PID' => '2727',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Ramin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '984',
        'PID' => '2728',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Sarkhur Tahruyi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '985',
        'PID' => '2732',
        'region_id' => '11',
        'country_id' => '197',
        'name' => 'Tang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '986',
        'PID' => '2737',
        'region_id' => '11',
        'country_id' => '198',
        'name' => 'Umm Qasr',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '987',
        'PID' => '2738',
        'region_id' => '11',
        'country_id' => '199',
        'name' => 'Ashdod',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '988',
        'PID' => '2739',
        'region_id' => '11',
        'country_id' => '199',
        'name' => 'Ashkelon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '989',
        'PID' => '2741',
        'region_id' => '11',
        'country_id' => '199',
        'name' => 'Hadera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '990',
        'PID' => '2742',
        'region_id' => '11',
        'country_id' => '199',
        'name' => 'Haifa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '991',
        'PID' => '2759',
        'region_id' => '11',
        'country_id' => '203',
        'name' => 'Tripoli Port of Lebanon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '992',
        'PID' => '2761',
        'region_id' => '11',
        'country_id' => '204',
        'name' => 'Mina Al Fahal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '993',
        'PID' => '2765',
        'region_id' => '11',
        'country_id' => '204',
        'name' => 'Salalah',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '994',
        'PID' => '2767',
        'region_id' => '11',
        'country_id' => '205',
        'name' => 'Al Rayyan Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '995',
        'PID' => '2768',
        'region_id' => '11',
        'country_id' => '205',
        'name' => 'Al Shaheen Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '996',
        'PID' => '2772',
        'region_id' => '11',
        'country_id' => '205',
        'name' => 'Ras Laffan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '997',
        'PID' => '2775',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Duba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '998',
        'PID' => '2776',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Duba Bulk Plant Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '999',
        'PID' => '2777',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Jeddah Islamic Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1000',
        'PID' => '2782',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Rabigh',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1001',
        'PID' => '2783',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Ras al Ghar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1002',
        'PID' => '2784',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Ras al Khafji',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1003',
        'PID' => '2785',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Ras al Mishab',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1004',
        'PID' => '2786',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Ras Tanura',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1005',
        'PID' => '2788',
        'region_id' => '11',
        'country_id' => '206',
        'name' => 'Yanbu Al-Bahar Commercial Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1006',
        'PID' => '2791',
        'region_id' => '11',
        'country_id' => '207',
        'name' => 'Banias Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1007',
        'PID' => '2797',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Alanya',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1008',
        'PID' => '2798',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Alemdar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1009',
        'PID' => '2799',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Aliaga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1010',
        'PID' => '2800',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Ambarli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1011',
        'PID' => '2801',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Ayvalik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1012',
        'PID' => '2802',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Bandirma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1013',
        'PID' => '2804',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Bodrum',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1014',
        'PID' => '2805',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Bosphorus (Istanbul) Strait',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1015',
        'PID' => '2806',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Botas (Ceyhan) Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1016',
        'PID' => '2810',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Dikili',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1017',
        'PID' => '2812',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Eregli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1018',
        'PID' => '2814',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Fethiye',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1019',
        'PID' => '2816',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Gelibolu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1020',
        'PID' => '2817',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Gemlik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1021',
        'PID' => '2818',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Giresun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1022',
        'PID' => '2821',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Gulluk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1023',
        'PID' => '2822',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Haydarpasa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1024',
        'PID' => '2823',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Hopa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1025',
        'PID' => '2825',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Inebolu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1026',
        'PID' => '2826',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Iskenderun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1027',
        'PID' => '2827',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Istanbul',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1028',
        'PID' => '2828',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Izmir',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1029',
        'PID' => '2829',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Izmit',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1030',
        'PID' => '2830',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Karabiga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1031',
        'PID' => '2831',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Kusadasi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1032',
        'PID' => '2832',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Marmaris',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1033',
        'PID' => '2833',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Mersin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1034',
        'PID' => '2834',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Mudanya',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1035',
        'PID' => '2836',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Ordu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1036',
        'PID' => '2837',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Rize',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1037',
        'PID' => '2838',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Samsun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1038',
        'PID' => '2840',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Sinop',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1039',
        'PID' => '2841',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Tasucu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1040',
        'PID' => '2842',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Tekirdag',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1041',
        'PID' => '2843',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Trabzon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1042',
        'PID' => '2845',
        'region_id' => '11',
        'country_id' => '208',
        'name' => 'Zonguldak',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1043',
        'PID' => '2849',
        'region_id' => '11',
        'country_id' => '210',
        'name' => 'Dubai Port Rashid',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1044',
        'PID' => '2851',
        'region_id' => '11',
        'country_id' => '210',
        'name' => 'Jebel Ali',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1045',
        'PID' => '2856',
        'region_id' => '11',
        'country_id' => '211',
        'name' => 'Aden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1046',
        'PID' => '2857',
        'region_id' => '11',
        'country_id' => '211',
        'name' => 'Ash Shihr Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1047',
        'PID' => '2858',
        'region_id' => '11',
        'country_id' => '211',
        'name' => 'Hodeidah',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1048',
        'PID' => '2861',
        'region_id' => '11',
        'country_id' => '211',
        'name' => 'Nishtun',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1049',
        'PID' => '2862',
        'region_id' => '11',
        'country_id' => '211',
        'name' => 'Ras Isa Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1050',
        'PID' => '2867',
        'region_id' => '12',
        'country_id' => '214',
        'name' => 'Oranjestad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1051',
        'PID' => '2870',
        'region_id' => '12',
        'country_id' => '215',
        'name' => 'Freeport Container Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1052',
        'PID' => '2874',
        'region_id' => '12',
        'country_id' => '215',
        'name' => 'Nassau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1053',
        'PID' => '2876',
        'region_id' => '12',
        'country_id' => '215',
        'name' => 'South Riding Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1054',
        'PID' => '2877',
        'region_id' => '12',
        'country_id' => '216',
        'name' => 'Bridgetown',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1055',
        'PID' => '2878',
        'region_id' => '12',
        'country_id' => '217',
        'name' => 'Freeport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1056',
        'PID' => '2879',
        'region_id' => '12',
        'country_id' => '217',
        'name' => 'Hamilton Bermuda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1057',
        'PID' => '2880',
        'region_id' => '12',
        'country_id' => '217',
        'name' => 'St. George\'s',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1058',
        'PID' => '2881',
        'region_id' => '12',
        'country_id' => '218',
        'name' => 'Cayman Brac',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1059',
        'PID' => '2883',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Antilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1060',
        'PID' => '2887',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Boca Grande',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1061',
        'PID' => '2888',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Cabanas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1062',
        'PID' => '2889',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Caibarien',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1063',
        'PID' => '2890',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Cardenas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1064',
        'PID' => '2891',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Casilda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1065',
        'PID' => '2892',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Cienfuegos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1066',
        'PID' => '2893',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Felton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1067',
        'PID' => '2895',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Guayabal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1068',
        'PID' => '2897',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Isabela de Sagua',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1069',
        'PID' => '2898',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Jucaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1070',
        'PID' => '2900',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Manati',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1071',
        'PID' => '2902',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Mariel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1072',
        'PID' => '2905',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Nicaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1073',
        'PID' => '2906',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Nueva Gerona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1074',
        'PID' => '2908',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Palo Alto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1075',
        'PID' => '2909',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Pastelillo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1076',
        'PID' => '2910',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Preston',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1077',
        'PID' => '2911',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Puerto Padre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1078',
        'PID' => '2913',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Santa Cruz del Sur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1079',
        'PID' => '2916',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Santiago de Cuba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1080',
        'PID' => '2918',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Tunas de Zaza',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1081',
        'PID' => '2919',
        'region_id' => '12',
        'country_id' => '219',
        'name' => 'Vita',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1082',
        'PID' => '2920',
        'region_id' => '12',
        'country_id' => '220',
        'name' => 'Portsmouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1083',
        'PID' => '2921',
        'region_id' => '12',
        'country_id' => '220',
        'name' => 'Roseau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1084',
        'PID' => '2925',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Boca Chica',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1085',
        'PID' => '2926',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Cabo Rojo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1086',
        'PID' => '2927',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Catalina Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1087',
        'PID' => '2928',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'La Romana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1088',
        'PID' => '2929',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Manzanillo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1089',
        'PID' => '2931',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Puerto Plata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1090',
        'PID' => '2932',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Puerto Viejo de Azua',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1091',
        'PID' => '2934',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Rio Haina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1092',
        'PID' => '2935',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'San Pedro de Macoris',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1093',
        'PID' => '2936',
        'region_id' => '12',
        'country_id' => '221',
        'name' => 'Santo Domingo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1094',
        'PID' => '2937',
        'region_id' => '12',
        'country_id' => '222',
        'name' => 'Saint George\'s Grenada',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1095',
        'PID' => '2938',
        'region_id' => '12',
        'country_id' => '223',
        'name' => 'Basse-Terre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1096',
        'PID' => '2939',
        'region_id' => '12',
        'country_id' => '223',
        'name' => 'Gustavia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1097',
        'PID' => '2940',
        'region_id' => '12',
        'country_id' => '223',
        'name' => 'Pointe-e-Pitre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1098',
        'PID' => '2941',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Cap Haitien',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1099',
        'PID' => '2942',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Corail',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1100',
        'PID' => '2944',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Jacmel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1101',
        'PID' => '2947',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Miragoane',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1102',
        'PID' => '2948',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Petit Goave',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1103',
        'PID' => '2950',
        'region_id' => '12',
        'country_id' => '224',
        'name' => 'Port-au-Prince',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1104',
        'PID' => '2953',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Kingston',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1105',
        'PID' => '2954',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Lucea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1106',
        'PID' => '2955',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Montego Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1107',
        'PID' => '2957',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Ocho Rios',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1108',
        'PID' => '2958',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Port Antonio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1109',
        'PID' => '2959',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Port Esquivel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1110',
        'PID' => '2960',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Port Kaiser',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1111',
        'PID' => '2961',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Port Rhoades',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1112',
        'PID' => '2962',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Port Royal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1113',
        'PID' => '2963',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Rio Bueno',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1114',
        'PID' => '2964',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Rocky Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1115',
        'PID' => '2966',
        'region_id' => '12',
        'country_id' => '225',
        'name' => 'Savanna La Mar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1116',
        'PID' => '2967',
        'region_id' => '12',
        'country_id' => '226',
        'name' => 'Fort De France',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1117',
        'PID' => '2968',
        'region_id' => '12',
        'country_id' => '226',
        'name' => 'La Trinite',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1118',
        'PID' => '2972',
        'region_id' => '12',
        'country_id' => '228',
        'name' => 'Bopec Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1119',
        'PID' => '2974',
        'region_id' => '12',
        'country_id' => '228',
        'name' => 'Caracas Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1120',
        'PID' => '2976',
        'region_id' => '12',
        'country_id' => '228',
        'name' => 'Kralendijk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1121',
        'PID' => '2977',
        'region_id' => '12',
        'country_id' => '228',
        'name' => 'Philipspburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1122',
        'PID' => '2979',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Aguadilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1123',
        'PID' => '2981',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Arecibo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1124',
        'PID' => '2982',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Arroyo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1125',
        'PID' => '2983',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Ceiba Roosevelt Roads Naval Station',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1126',
        'PID' => '2987',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Guayanilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1127',
        'PID' => '2988',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Isabela Segunda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1128',
        'PID' => '2990',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Las Mareas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1129',
        'PID' => '2991',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Mayaguez',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1130',
        'PID' => '2992',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Playa de Humacao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1131',
        'PID' => '2994',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'Ponce',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1132',
        'PID' => '2997',
        'region_id' => '12',
        'country_id' => '229',
        'name' => 'San Juan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1133',
        'PID' => '3001',
        'region_id' => '12',
        'country_id' => '230',
        'name' => 'Basseterre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1134',
        'PID' => '3002',
        'region_id' => '12',
        'country_id' => '230',
        'name' => 'Charlestown',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1135',
        'PID' => '3003',
        'region_id' => '12',
        'country_id' => '231',
        'name' => 'Castries',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1136',
        'PID' => '3006',
        'region_id' => '12',
        'country_id' => '231',
        'name' => 'Vieux Fort',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1137',
        'PID' => '3007',
        'region_id' => '12',
        'country_id' => '232',
        'name' => 'Arnos Vale',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1138',
        'PID' => '3010',
        'region_id' => '12',
        'country_id' => '232',
        'name' => 'Kingstown',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1139',
        'PID' => '3011',
        'region_id' => '12',
        'country_id' => '232',
        'name' => 'Elizabeth Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1140',
        'PID' => '3012',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Brighton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1141',
        'PID' => '3013',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Chaguaramas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1142',
        'PID' => '3014',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Cronstadt Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1143',
        'PID' => '3017',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Point Fortin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1144',
        'PID' => '3018',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Point Lisas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1145',
        'PID' => '3020',
        'region_id' => '12',
        'country_id' => '233',
        'name' => 'Port of Spain',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1146',
        'PID' => '3026',
        'region_id' => '12',
        'country_id' => '235',
        'name' => 'Purcell Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1147',
        'PID' => '3028',
        'region_id' => '12',
        'country_id' => '236',
        'name' => 'Christiansted ',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1148',
        'PID' => '3030',
        'region_id' => '12',
        'country_id' => '236',
        'name' => 'Cruz Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1149',
        'PID' => '3031',
        'region_id' => '12',
        'country_id' => '236',
        'name' => 'Frederiksted',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1150',
        'PID' => '3036',
        'region_id' => '13',
        'country_id' => '238',
        'name' => 'Varna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1151',
        'PID' => '3038',
        'region_id' => '13',
        'country_id' => '239',
        'name' => 'Usti Nad Labem',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1152',
        'PID' => '3040',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Darlowo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1153',
        'PID' => '3042',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Gdansk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1154',
        'PID' => '3044',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Gdynia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1155',
        'PID' => '3047',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Kolobrzeg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1156',
        'PID' => '3048',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Police',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1157',
        'PID' => '3049',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Szczecin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1158',
        'PID' => '3050',
        'region_id' => '13',
        'country_id' => '241',
        'name' => 'Ustka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1159',
        'PID' => '3052',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Basarabi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1160',
        'PID' => '3053',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Braila',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1161',
        'PID' => '3056',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Cernavoda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1162',
        'PID' => '3058',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Constantza',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1163',
        'PID' => '3059',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Drencova',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1164',
        'PID' => '3061',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Galati',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1165',
        'PID' => '3064',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Luminita',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1166',
        'PID' => '3065',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Mangalia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1167',
        'PID' => '3066',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Medgidia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1168',
        'PID' => '3069',
        'region_id' => '13',
        'country_id' => '242',
        'name' => 'Tulcea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1169',
        'PID' => '3071',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Aksarka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1170',
        'PID' => '3072',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Aleksandrovsk Sakhalinsky Sea Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1171',
        'PID' => '3075',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Anadyr Commercial Sea Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1172',
        'PID' => '3076',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Anapa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1173',
        'PID' => '3079',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Arkhangelsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1174',
        'PID' => '3081',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Azov',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1175',
        'PID' => '3088',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'De Kastri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1176',
        'PID' => '3091',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Dudinka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1177',
        'PID' => '3099',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Igarka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1178',
        'PID' => '3104',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kaliningrad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1179',
        'PID' => '3106',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kandalaksha',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1180',
        'PID' => '3113',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kharsaim',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1181',
        'PID' => '3114',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kholmsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1182',
        'PID' => '3116',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kimk\'yasuy',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1183',
        'PID' => '3120',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Korsakov',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1184',
        'PID' => '3122',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Krasnoyarsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1185',
        'PID' => '3123',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Kronshtadt',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1186',
        'PID' => '3126',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Lazarev',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1187',
        'PID' => '3127',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Lomonosov',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1188',
        'PID' => '3128',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Magadan Commercial Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1189',
        'PID' => '3132',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Mezen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1190',
        'PID' => '3134',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Murmansk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1191',
        'PID' => '3136',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Nakhodka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1192',
        'PID' => '3139',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Nevelsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1193',
        'PID' => '3140',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Nikolaevsk on Amur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1194',
        'PID' => '3145',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Novorossiysk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1195',
        'PID' => '3158',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Pevek',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1196',
        'PID' => '3160',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Poronaysk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1197',
        'PID' => '3161',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Posyet',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1198',
        'PID' => '3163',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Primorsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1199',
        'PID' => '3164',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Priobye',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1200',
        'PID' => '3172',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Salemal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1201',
        'PID' => '3175',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Saratov',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1202',
        'PID' => '3176',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Sarepta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1203',
        'PID' => '3179',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Sochi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1204',
        'PID' => '3182',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Sovgavan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1205',
        'PID' => '3183',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'St. Petersburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1206',
        'PID' => '3185',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Taganrog',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1207',
        'PID' => '3187',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Tarko-Sale',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1208',
        'PID' => '3190',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Temryuk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1209',
        'PID' => '3191',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Tiksi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1210',
        'PID' => '3193',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Tuapse',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1211',
        'PID' => '3194',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Tver',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1212',
        'PID' => '3197',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Uglegorsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1213',
        'PID' => '3198',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Ulan-Ude',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1214',
        'PID' => '3205',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Vanzetur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1215',
        'PID' => '3207',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Vitino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1216',
        'PID' => '3208',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Vladivostok',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1217',
        'PID' => '3211',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Vostochny',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1218',
        'PID' => '3213',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Vyborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1219',
        'PID' => '3218',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Yeysk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1220',
        'PID' => '3220',
        'region_id' => '13',
        'country_id' => '243',
        'name' => 'Zarubino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1221',
        'PID' => '3222',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Belgorod - Dnestronsky',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1222',
        'PID' => '3223',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Berdyansk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1223',
        'PID' => '3224',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Evpatoria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1224',
        'PID' => '3225',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Feodosia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1225',
        'PID' => '3228',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Kerch',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1226',
        'PID' => '3229',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Kherson Commerical Seaport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1227',
        'PID' => '3230',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Mariupol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1228',
        'PID' => '3231',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Nikolaev',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1229',
        'PID' => '3232',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Odessa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1230',
        'PID' => '3234',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Reni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1231',
        'PID' => '3235',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Sevastopol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1232',
        'PID' => '3236',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Skadovsk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1233',
        'PID' => '3237',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Ust-Dunaisk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1234',
        'PID' => '3238',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Yalta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1235',
        'PID' => '3239',
        'region_id' => '13',
        'country_id' => '245',
        'name' => 'Yuzhny',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1236',
        'PID' => '3240',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Aabenraa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1237',
        'PID' => '3242',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Aalborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1238',
        'PID' => '3243',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Aarhus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1239',
        'PID' => '3248',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Allinge',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1240',
        'PID' => '3250',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Arnager Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1241',
        'PID' => '3256',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Bandholm',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1242',
        'PID' => '3263',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Dania',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1243',
        'PID' => '3267',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Egernsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1244',
        'PID' => '3268',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Ensted',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1245',
        'PID' => '3269',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Esbjerg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1246',
        'PID' => '3271',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Fakse Ladeplads Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1247',
        'PID' => '3274',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Fredericia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1248',
        'PID' => '3275',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Fredericia Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1249',
        'PID' => '3276',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Frederikshavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1250',
        'PID' => '3278',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Frederiksvaerk Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1251',
        'PID' => '3285',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Gulfhavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1252',
        'PID' => '3287',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Haderslev',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1253',
        'PID' => '3288',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Hadsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1254',
        'PID' => '3292',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Hanstholm',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1255',
        'PID' => '3293',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Hasle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1256',
        'PID' => '3294',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Havneby Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1257',
        'PID' => '3298',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Hirtshals',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1258',
        'PID' => '3299',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Hobro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1259',
        'PID' => '3300',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Holbaek',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1260',
        'PID' => '3302',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Holstebro - Struer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1261',
        'PID' => '3304',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Horsens',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1262',
        'PID' => '3310',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Kalundborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1263',
        'PID' => '3312',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Kerteminde',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1264',
        'PID' => '3315',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Kolding',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1265',
        'PID' => '3317',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Korsoer Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1266',
        'PID' => '3321',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Lemvig',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1267',
        'PID' => '3323',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Listed Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1268',
        'PID' => '3327',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Mariager',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1269',
        'PID' => '3328',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Marstal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1270',
        'PID' => '3331',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Middelfart',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1271',
        'PID' => '3334',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Naestved',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1272',
        'PID' => '3335',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Nakskov',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1273',
        'PID' => '3336',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Nekso',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1274',
        'PID' => '3339',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Nyborg ADP Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1275',
        'PID' => '3341',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Nykobing Falster',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1276',
        'PID' => '3342',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Nykobing Mors',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1277',
        'PID' => '3347',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Odense',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1278',
        'PID' => '3348',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Odense Lindoe Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1279',
        'PID' => '3352',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Randers',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1280',
        'PID' => '3355',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Ringkobing',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1281',
        'PID' => '3356',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Rodbyhavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1282',
        'PID' => '3358',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Ronne Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1283',
        'PID' => '3361',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Rudkobing',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1284',
        'PID' => '3369',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Skaelskor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1285',
        'PID' => '3370',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Skaerbaek',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1286',
        'PID' => '3375',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Sonderborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1287',
        'PID' => '3383',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Stubbekobing',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1288',
        'PID' => '3384',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Studstrup',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1289',
        'PID' => '3386',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Svendborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1290',
        'PID' => '3389',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Thisted',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1291',
        'PID' => '3392',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Tuborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1292',
        'PID' => '3396',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Vejle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1293',
        'PID' => '3399',
        'region_id' => '14',
        'country_id' => '246',
        'name' => 'Vordingborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1294',
        'PID' => '3408',
        'region_id' => '14',
        'country_id' => '247',
        'name' => 'Manilaiu Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1295',
        'PID' => '3415',
        'region_id' => '14',
        'country_id' => '247',
        'name' => 'Parnu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1296',
        'PID' => '3418',
        'region_id' => '14',
        'country_id' => '247',
        'name' => 'Roomassaare Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1297',
        'PID' => '3419',
        'region_id' => '14',
        'country_id' => '247',
        'name' => 'Sillamae - SILPORT',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1298',
        'PID' => '3423',
        'region_id' => '14',
        'country_id' => '247',
        'name' => 'Tallinn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1299',
        'PID' => '3426',
        'region_id' => '14',
        'country_id' => '248',
        'name' => 'Fuglafjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1300',
        'PID' => '3427',
        'region_id' => '14',
        'country_id' => '248',
        'name' => 'Kongshavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1301',
        'PID' => '3428',
        'region_id' => '14',
        'country_id' => '248',
        'name' => 'Thorshavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1302',
        'PID' => '3429',
        'region_id' => '14',
        'country_id' => '248',
        'name' => 'Tvoroyri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1303',
        'PID' => '3430',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Ekenas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1304',
        'PID' => '3431',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Hamina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1305',
        'PID' => '3432',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Hanko',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1306',
        'PID' => '3434',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Helsinki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1307',
        'PID' => '3436',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Inkoo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1308',
        'PID' => '3438',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Jakobstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1309',
        'PID' => '3441',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Kaskinen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1310',
        'PID' => '3443',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Kemi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1311',
        'PID' => '3444',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Kokkola',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1312',
        'PID' => '3445',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Kotka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1313',
        'PID' => '3448',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Kumpusalmi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1314',
        'PID' => '3452',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Loviisa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1315',
        'PID' => '3453',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Mantyluoto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1316',
        'PID' => '3454',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Mariehamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1317',
        'PID' => '3455',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Martinniemi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1318',
        'PID' => '3458',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Naantali',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1319',
        'PID' => '3459',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Oulu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1320',
        'PID' => '3460',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Pansio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1321',
        'PID' => '3461',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Pargas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1322',
        'PID' => '3462',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Pateniemi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1323',
        'PID' => '3463',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Pori',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1324',
        'PID' => '3464',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Porkkala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1325',
        'PID' => '3465',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Porvoo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1326',
        'PID' => '3467',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Raahe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1327',
        'PID' => '3468',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Rahja',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1328',
        'PID' => '3469',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Rauma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1329',
        'PID' => '3470',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Reposaari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1330',
        'PID' => '3471',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Ristiina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1331',
        'PID' => '3473',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Saimaa Canal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1332',
        'PID' => '3474',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Savonlinna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1333',
        'PID' => '3478',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Tahkoluoto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1334',
        'PID' => '3479',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Tolkkinen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1335',
        'PID' => '3480',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Toppila',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1336',
        'PID' => '3481',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Tornio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1337',
        'PID' => '3482',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Turku',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1338',
        'PID' => '3484',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Uusikaupunki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1339',
        'PID' => '3485',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Vaasa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1340',
        'PID' => '3487',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Veitsiluoto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1341',
        'PID' => '3488',
        'region_id' => '14',
        'country_id' => '249',
        'name' => 'Vuoksen Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1342',
        'PID' => '3491',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Akureyri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1343',
        'PID' => '3492',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Arnarstapi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1344',
        'PID' => '3494',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Bildudalur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1345',
        'PID' => '3496',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Bolungarvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1346',
        'PID' => '3498',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Borgarnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1347',
        'PID' => '3500',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Budardalur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1348',
        'PID' => '3501',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Dalvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1349',
        'PID' => '3503',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Drangsnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1350',
        'PID' => '3504',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Eskifjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1351',
        'PID' => '3506',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Faskrudsfjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1352',
        'PID' => '3512',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Grundartangi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1353',
        'PID' => '3513',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Hafnarfjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1354',
        'PID' => '3515',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Hauganes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1355',
        'PID' => '3520',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Hornafjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1356',
        'PID' => '3521',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Husavik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1357',
        'PID' => '3523',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Isafjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1358',
        'PID' => '3524',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Keflavik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1359',
        'PID' => '3525',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Kopasker',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1360',
        'PID' => '3527',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Midsandur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1361',
        'PID' => '3528',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Neskaupstadur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1362',
        'PID' => '3538',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Reykjavik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1363',
        'PID' => '3540',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Sandgerdi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1364',
        'PID' => '3542',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Seydisfjordur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1365',
        'PID' => '3543',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Siglufjord',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1366',
        'PID' => '3548',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Sudavik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1367',
        'PID' => '3552',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Thingeyri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1368',
        'PID' => '3553',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Tiroilmyri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1369',
        'PID' => '3554',
        'region_id' => '14',
        'country_id' => '250',
        'name' => 'Vestmannaeyjar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1370',
        'PID' => '3557',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Arklow',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1371',
        'PID' => '3559',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Ballina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1372',
        'PID' => '3560',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Baltimore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1373',
        'PID' => '3564',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Cahirsiveen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1374',
        'PID' => '3566',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Castletownbere Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1375',
        'PID' => '3568',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Cobh Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1376',
        'PID' => '3569',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Cork',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1377',
        'PID' => '3570',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Drogheda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1378',
        'PID' => '3571',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Dublin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1379',
        'PID' => '3574',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Dundalk',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1380',
        'PID' => '3576',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Dunmore East',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1381',
        'PID' => '3578',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Foynes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1382',
        'PID' => '3579',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Galway',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1383',
        'PID' => '3580',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Greenore',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1384',
        'PID' => '3581',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Howth Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1385',
        'PID' => '3586',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Kilrush',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1386',
        'PID' => '3587',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Kinsale',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1387',
        'PID' => '3592',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'New Ross',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1388',
        'PID' => '3594',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Rosslare Europort',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1389',
        'PID' => '3599',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Waterford',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1390',
        'PID' => '3600',
        'region_id' => '14',
        'country_id' => '251',
        'name' => 'Westport Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1391',
        'PID' => '3606',
        'region_id' => '14',
        'country_id' => '252',
        'name' => 'Liepajas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1392',
        'PID' => '3611',
        'region_id' => '14',
        'country_id' => '252',
        'name' => 'Ventspils',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1393',
        'PID' => '3613',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Agotnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1394',
        'PID' => '3615',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Alesund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1395',
        'PID' => '3617',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Alta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1396',
        'PID' => '3618',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Alvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1397',
        'PID' => '3619',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Amnes Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1398',
        'PID' => '3621',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Andenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1399',
        'PID' => '3624',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Anstadsjoen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1400',
        'PID' => '3625',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Ardalstangen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1401',
        'PID' => '3626',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Arendal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1402',
        'PID' => '3631',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Ballstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1403',
        'PID' => '3632',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Barkestad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1404',
        'PID' => '3634',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Bergen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1405',
        'PID' => '3641',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Bodo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1406',
        'PID' => '3649',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Borkenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1407',
        'PID' => '3655',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Bronnoysund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1408',
        'PID' => '3659',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Drammen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1409',
        'PID' => '3660',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Dverberg Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1410',
        'PID' => '3661',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Egersund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1411',
        'PID' => '3667',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Enga Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1412',
        'PID' => '3671',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Farsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1413',
        'PID' => '3677',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Flekkefjord',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1414',
        'PID' => '3678',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Flesnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1415',
        'PID' => '3680',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Fornes Miljostasjon Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1416',
        'PID' => '3688',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Grenland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1417',
        'PID' => '3693',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Halden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1418',
        'PID' => '3696',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Hammerfest',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1419',
        'PID' => '3700',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Harstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1420',
        'PID' => '3702',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Haugesund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1421',
        'PID' => '3704',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Hellandsberg batforening',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1422',
        'PID' => '3707',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Henningsvaer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1423',
        'PID' => '3713',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Holmestrand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1424',
        'PID' => '3716',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Horten',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1425',
        'PID' => '3719',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Husnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1426',
        'PID' => '3721',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Inndyr Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1427',
        'PID' => '3722',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Innhavet Sagfjorden Batforening Gjestehavn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1428',
        'PID' => '3729',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Karmsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1429',
        'PID' => '3730',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kasfjord',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1430',
        'PID' => '3734',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kirkenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1431',
        'PID' => '3736',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kjerringoy',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1432',
        'PID' => '3751',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kopervik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1433',
        'PID' => '3752',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Korsnes Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1434',
        'PID' => '3753',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kragero',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1435',
        'PID' => '3755',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kristiansand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1436',
        'PID' => '3756',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Kvalnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1437',
        'PID' => '3759',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Larvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1438',
        'PID' => '3763',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Leirvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1439',
        'PID' => '3765',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Levanger',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1440',
        'PID' => '3767',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Lillesand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1441',
        'PID' => '3768',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Lodingen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1442',
        'PID' => '3769',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Lonkanholman',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1443',
        'PID' => '3770',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Lundenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1444',
        'PID' => '3772',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Malm',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1445',
        'PID' => '3773',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Maloy',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1446',
        'PID' => '3774',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Mandal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1447',
        'PID' => '3784',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Molde',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1448',
        'PID' => '3788',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Mosjoen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1449',
        'PID' => '3791',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Moss',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1450',
        'PID' => '3792',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Mosterhamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1451',
        'PID' => '3798',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Namsos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1452',
        'PID' => '3799',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Napp',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1453',
        'PID' => '3807',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Nordmela',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1454',
        'PID' => '3809',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Nordvaernes Batforening',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1455',
        'PID' => '3812',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Nyksund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1456',
        'PID' => '3813',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Odda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1457',
        'PID' => '3814',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Oksneshamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1458',
        'PID' => '3819',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Orkanger',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1459',
        'PID' => '3822',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Orsvagvaer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1460',
        'PID' => '3823',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Oslo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1461',
        'PID' => '3827',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Reine',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1462',
        'PID' => '3832',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Risor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1463',
        'PID' => '3838',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Rosvik Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1464',
        'PID' => '3840',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sagvag',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1465',
        'PID' => '3843',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sandefjord',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1466',
        'PID' => '3844',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sandnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1467',
        'PID' => '3845',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sandnessjoen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1468',
        'PID' => '3846',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sandset',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1469',
        'PID' => '3847',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sandsoy Ferry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1470',
        'PID' => '3850',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sauda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1471',
        'PID' => '3861',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Skrova',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1472',
        'PID' => '3863',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Skutvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1473',
        'PID' => '3866',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Slattnes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1474',
        'PID' => '3875',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sortland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1475',
        'PID' => '3876',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sorvagen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1476',
        'PID' => '3878',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stamsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1477',
        'PID' => '3881',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stavanger',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1478',
        'PID' => '3883',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Steinkjer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1479',
        'PID' => '3885',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stokkvagen fergekai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1480',
        'PID' => '3887',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stokmarknes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1481',
        'PID' => '3888',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stora Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1482',
        'PID' => '3896',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stottvaer Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1483',
        'PID' => '3897',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stovset Havn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1484',
        'PID' => '3898',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Straume',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1485',
        'PID' => '3900',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Strengelvag',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1486',
        'PID' => '3901',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Stronstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1487',
        'PID' => '3907',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Sunndalsora',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1488',
        'PID' => '3909',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Svelgen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1489',
        'PID' => '3910',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Svolvaer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1490',
        'PID' => '3913',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Tau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1491',
        'PID' => '3916',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Tjotta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1492',
        'PID' => '3918',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Tonsberg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1493',
        'PID' => '3920',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Tromso',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1494',
        'PID' => '3921',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Trondheim',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1495',
        'PID' => '3922',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Tvedestrand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1496',
        'PID' => '3926',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Vadso',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1497',
        'PID' => '3932',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Vaksdal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1498',
        'PID' => '3935',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Vardo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1499',
        'PID' => '3940',
        'region_id' => '14',
        'country_id' => '254',
        'name' => 'Vestersand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1500',
        'PID' => '3941',
        'region_id' => '14',
        'country_id' => '255',
        'name' => 'Barentsburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1501',
        'PID' => '3942',
        'region_id' => '14',
        'country_id' => '255',
        'name' => 'Longyearbyen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1502',
        'PID' => '3943',
        'region_id' => '14',
        'country_id' => '255',
        'name' => 'Ny-Alesund Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1503',
        'PID' => '3944',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Ahus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1504',
        'PID' => '3948',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Degerhamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1505',
        'PID' => '3952',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Forsmark',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1506',
        'PID' => '3953',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Gavle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1507',
        'PID' => '3954',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Goteborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1508',
        'PID' => '3957',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Hallstavik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1509',
        'PID' => '3958',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Halmstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1510',
        'PID' => '3960',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Hargshamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1511',
        'PID' => '3961',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Harnosand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1512',
        'PID' => '3962',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Helsingborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1513',
        'PID' => '3963',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Hoganas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1514',
        'PID' => '3964',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Hornefors',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1515',
        'PID' => '3965',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Hudiksvall',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1516',
        'PID' => '3966',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Iggesund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1517',
        'PID' => '3967',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Kalmar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1518',
        'PID' => '3970',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Karlsborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1519',
        'PID' => '3971',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Karlshamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1520',
        'PID' => '3972',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Karlskrona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1521',
        'PID' => '3974',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Klintehamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1522',
        'PID' => '3975',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Koping',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1523',
        'PID' => '3979',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Landskrona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1524',
        'PID' => '3980',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Lidkoping',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1525',
        'PID' => '3981',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Lomma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1526',
        'PID' => '3982',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Lulea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1527',
        'PID' => '3983',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Lysekil',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1528',
        'PID' => '3984',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Mariestad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1529',
        'PID' => '3985',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Marstrand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1530',
        'PID' => '3987',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Nattraby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1531',
        'PID' => '3988',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Norrkoping',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1532',
        'PID' => '3989',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Norrsundet',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1533',
        'PID' => '3990',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Nynashamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1534',
        'PID' => '3991',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Ornskoldsvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1535',
        'PID' => '3992',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Oskarshamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1536',
        'PID' => '3994',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Oxelosund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1537',
        'PID' => '3996',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Pitea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1538',
        'PID' => '3997',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Ronehamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1539',
        'PID' => '3998',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Ronneby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1540',
        'PID' => '3999',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Rundvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1541',
        'PID' => '4000',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Simrishamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1542',
        'PID' => '4002',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Skoghall',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1543',
        'PID' => '4003',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Skutskar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1544',
        'PID' => '4004',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Slite',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1545',
        'PID' => '4005',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Soderhamn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1546',
        'PID' => '4006',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Sodertalje',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1547',
        'PID' => '4007',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Solvesborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1548',
        'PID' => '4008',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Stenungsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1549',
        'PID' => '4009',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Stockholm',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1550',
        'PID' => '4011',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Stroemstad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1551',
        'PID' => '4012',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Sundsvall',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1552',
        'PID' => '4013',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Trelleborg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1553',
        'PID' => '4014',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Trollhattan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1554',
        'PID' => '4015',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Uddevalla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1555',
        'PID' => '4017',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Vallvik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1556',
        'PID' => '4019',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Varberg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1557',
        'PID' => '4020',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Vasteras',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1558',
        'PID' => '4021',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Vastervik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1559',
        'PID' => '4023',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Visby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1560',
        'PID' => '4025',
        'region_id' => '14',
        'country_id' => '256',
        'name' => 'Ystad',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1561',
        'PID' => '4028',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Aberdour Braefoot Bay Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1562',
        'PID' => '4033',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Arbroath',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1563',
        'PID' => '4036',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ardrossan Clyde Marina Ltd',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1564',
        'PID' => '4037',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ardrossan Ferry Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1565',
        'PID' => '4042',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ayr',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1566',
        'PID' => '4044',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Balintore Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1567',
        'PID' => '4049',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Barmouth Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1568',
        'PID' => '4050',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Barrow',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1569',
        'PID' => '4051',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Barrow Haven',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1570',
        'PID' => '4052',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Barry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1571',
        'PID' => '4053',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Bayble',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1572',
        'PID' => '4055',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Belfast',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1573',
        'PID' => '4057',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Berneray Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1574',
        'PID' => '4060',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Bird Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1575',
        'PID' => '4063',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Blyth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1576',
        'PID' => '4064',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Boston',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1577',
        'PID' => '4066',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Braye Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1578',
        'PID' => '4069',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Bridgwater',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1579',
        'PID' => '4071',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Bridport Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1580',
        'PID' => '4072',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Brightlingsea Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1581',
        'PID' => '4073',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Bristol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1582',
        'PID' => '4075',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Brixham Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1583',
        'PID' => '4079',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Buckie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1584',
        'PID' => '4081',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Burghead',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1585',
        'PID' => '4082',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Burntisland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1586',
        'PID' => '4089',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Campbeltown',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1587',
        'PID' => '4092',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Cardiff',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1588',
        'PID' => '4095',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Carrickfergus Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1589',
        'PID' => '4097',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Castlebay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1590',
        'PID' => '4098',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Castletown Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1591',
        'PID' => '4100',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Charlestown Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1592',
        'PID' => '4101',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Chatham Docks',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1593',
        'PID' => '4104',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Colchester',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1594',
        'PID' => '4105',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Coleraine',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1595',
        'PID' => '4111',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Cowes Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1596',
        'PID' => '4113',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Crinan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1597',
        'PID' => '4119',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Dagenham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1598',
        'PID' => '4121',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Derbyhaven Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1599',
        'PID' => '4123',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Dover',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1600',
        'PID' => '4126',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Dundee',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1601',
        'PID' => '4132',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Edinburgh Hound Point Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1602',
        'PID' => '4135',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ellesmere Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1603',
        'PID' => '4138',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Eyemouth Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1604',
        'PID' => '4140',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Falmouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1605',
        'PID' => '4145',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Finnart Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1606',
        'PID' => '4148',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Fishguard',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1607',
        'PID' => '4149',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Fleetwood',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1608',
        'PID' => '4153',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Flotta Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1609',
        'PID' => '4154',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Folkestone Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1610',
        'PID' => '4160',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Garlieston Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1611',
        'PID' => '4161',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Garston',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1612',
        'PID' => '4165',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Glensanda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1613',
        'PID' => '4168',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Goole',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1614',
        'PID' => '4169',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Gorey harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1615',
        'PID' => '4170',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Gosport Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1616',
        'PID' => '4174',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Grangemouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1617',
        'PID' => '4175',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Granton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1618',
        'PID' => '4176',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Gravesend',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1619',
        'PID' => '4179',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Great Yarmouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1620',
        'PID' => '4180',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Greenock Ocean Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1621',
        'PID' => '4181',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Greenwich',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1622',
        'PID' => '4183',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Grimsby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1623',
        'PID' => '4187',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Hartlepool',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1624',
        'PID' => '4189',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Harwich International Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1625',
        'PID' => '4193',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Heysham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1626',
        'PID' => '4194',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Holyhead Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1627',
        'PID' => '4195',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Houton Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1628',
        'PID' => '4197',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Hull',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1629',
        'PID' => '4198',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Hunterston Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1630',
        'PID' => '4200',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Immingham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1631',
        'PID' => '4203',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Inverness',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1632',
        'PID' => '4205',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ipswich',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1633',
        'PID' => '4214',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Killingholme Humber Sea Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1634',
        'PID' => '4215',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'King\'s Lynn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1635',
        'PID' => '4216',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Kingsnorth Oakham Ness Jetty',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1636',
        'PID' => '4217',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Kingsnorth Power Station',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1637',
        'PID' => '4226',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lancaster',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1638',
        'PID' => '4227',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Langstone Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1639',
        'PID' => '4228',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Largs Ferry Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1640',
        'PID' => '4229',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Larne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1641',
        'PID' => '4231',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Leith',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1642',
        'PID' => '4237',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Llanddulas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1643',
        'PID' => '4239',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lochaline',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1644',
        'PID' => '4240',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lochboisdale',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1645',
        'PID' => '4242',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lochmaddy',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1646',
        'PID' => '4243',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'London',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1647',
        'PID' => '4244',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Londonderry Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1648',
        'PID' => '4246',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lossiemouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1649',
        'PID' => '4248',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lowestoft',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1650',
        'PID' => '4250',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lydney Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1651',
        'PID' => '4252',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lymington Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1652',
        'PID' => '4253',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Lympstone Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1653',
        'PID' => '4258',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Manchester',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1654',
        'PID' => '4259',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Manchester Ship Canal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1655',
        'PID' => '4263',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Methil',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1656',
        'PID' => '4267',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Milford Haven',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1657',
        'PID' => '4271',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Montrose',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1658',
        'PID' => '4272',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Mostyn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1659',
        'PID' => '4278',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Newhaven Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1660',
        'PID' => '4281',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Nigg Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1661',
        'PID' => '4282',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'North Ronaldsay Pier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1662',
        'PID' => '4284',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Oban',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1663',
        'PID' => '4289',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Par',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1664',
        'PID' => '4290',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Partington',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1665',
        'PID' => '4291',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Peel Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1666',
        'PID' => '4294',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Penryn Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1667',
        'PID' => '4297',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Peterhead Bay Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1668',
        'PID' => '4298',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Pierowall Pier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1669',
        'PID' => '4300',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Plymouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1670',
        'PID' => '4303',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Poole Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1671',
        'PID' => '4305',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Port Edgar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1672',
        'PID' => '4309',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Port of Ness',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1673',
        'PID' => '4313',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Port Talbot',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1674',
        'PID' => '4318',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Portland Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1675',
        'PID' => '4323',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Portrush Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1676',
        'PID' => '4329',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ramsgate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1677',
        'PID' => '4330',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Rapness Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1678',
        'PID' => '4331',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Renfrew',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1679',
        'PID' => '4335',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Rosyth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1680',
        'PID' => '4341',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Rye Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1681',
        'PID' => '4343',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Saltburn',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1682',
        'PID' => '4345',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Saltend',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1683',
        'PID' => '4352',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Scarborough',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1684',
        'PID' => '4354',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Seaham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1685',
        'PID' => '4355',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Seaton Sluice Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1686',
        'PID' => '4358',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Sheerness',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1687',
        'PID' => '4360',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Shoreham Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1688',
        'PID' => '4362',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Silloth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1689',
        'PID' => '4365',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Southampton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1690',
        'PID' => '4367',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'St Helier Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1691',
        'PID' => '4368',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'St Margaret\'s Hope Pier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1692',
        'PID' => '4369',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'St Mary\'s',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1693',
        'PID' => '4370',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'St Mary\'s Holm Pier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1694',
        'PID' => '4372',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'St Sampson Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1695',
        'PID' => '4376',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Stonehaven Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1696',
        'PID' => '4377',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Stornoway',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1697',
        'PID' => '4379',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Stranraer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1698',
        'PID' => '4380',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Stromness',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1699',
        'PID' => '4382',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Sunderland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1700',
        'PID' => '4383',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Sutton Bridge Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1701',
        'PID' => '4384',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Swansea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1702',
        'PID' => '4386',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Tarbert',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1703',
        'PID' => '4387',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Teesport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1704',
        'PID' => '4389',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Tenby Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1705',
        'PID' => '4390',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Tilbury',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1706',
        'PID' => '4393',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Torbay Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1707',
        'PID' => '4395',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Troon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1708',
        'PID' => '4399',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Ullapool Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1709',
        'PID' => '4401',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Warrenpoint',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1710',
        'PID' => '4404',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Wemyss Bay Ferry Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1711',
        'PID' => '4406',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Weston Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1712',
        'PID' => '4407',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Weymouth Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1713',
        'PID' => '4408',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Whitby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1714',
        'PID' => '4411',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Whitstable Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1715',
        'PID' => '4413',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Wisbech Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1716',
        'PID' => '4415',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Workington',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1717',
        'PID' => '4417',
        'region_id' => '14',
        'country_id' => '257',
        'name' => 'Yarmouth Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1718',
        'PID' => '4418',
        'region_id' => '15',
        'country_id' => '258',
        'name' => 'Durres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1719',
        'PID' => '4419',
        'region_id' => '15',
        'country_id' => '258',
        'name' => 'Sarande',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1720',
        'PID' => '4420',
        'region_id' => '15',
        'country_id' => '258',
        'name' => 'Shengjin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1721',
        'PID' => '4422',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Bakar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1722',
        'PID' => '4425',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Dubrovnik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1723',
        'PID' => '4426',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Dugi Rat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1724',
        'PID' => '4430',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Korcula',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1725',
        'PID' => '4441',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Omisalj',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1726',
        'PID' => '4443',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Ploce',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1727',
        'PID' => '4444',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Plomin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1728',
        'PID' => '4445',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Porec Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1729',
        'PID' => '4446',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Pula',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1730',
        'PID' => '4450',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Rovinj',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1731',
        'PID' => '4451',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Senj',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1732',
        'PID' => '4452',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Sibenik',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1733',
        'PID' => '4453',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Split',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1734',
        'PID' => '4455',
        'region_id' => '15',
        'country_id' => '259',
        'name' => 'Zadar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1735',
        'PID' => '4456',
        'region_id' => '15',
        'country_id' => '260',
        'name' => 'Gibraltar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1736',
        'PID' => '4459',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Achladi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1737',
        'PID' => '4463',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Aghia Trias Megara Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1738',
        'PID' => '4465',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Alexandroupolis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1739',
        'PID' => '4470',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Antirrio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1740',
        'PID' => '4471',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Argostoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1741',
        'PID' => '4473',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Astakos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1742',
        'PID' => '4475',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Ayios Nikolaos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1743',
        'PID' => '4476',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Chalkis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1744',
        'PID' => '4478',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Chios',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1745',
        'PID' => '4483',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Domvrena',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1746',
        'PID' => '4488',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Gera Bay Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1747',
        'PID' => '4489',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Gythion',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1748',
        'PID' => '4492',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Iraklion',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1749',
        'PID' => '4493',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Itea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1750',
        'PID' => '4496',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Kalamata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1751',
        'PID' => '4498',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Kali Limenes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1752',
        'PID' => '4501',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Kapsali',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1753',
        'PID' => '4503',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Katakolon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1754',
        'PID' => '4506',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Keratsini',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1755',
        'PID' => '4509',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Kymassi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1756',
        'PID' => '4513',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Leros Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1757',
        'PID' => '4517',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Mesolongi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1758',
        'PID' => '4527',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Pachi Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1759',
        'PID' => '4532',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Perama',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1760',
        'PID' => '4534',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Piraeus Mikrolimano Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1761',
        'PID' => '4536',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Plomari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1762',
        'PID' => '4537',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Porto Rafti',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1763',
        'PID' => '4539',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Preveza',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1764',
        'PID' => '4540',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Psakhna Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1765',
        'PID' => '4544',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Rethimnon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1766',
        'PID' => '4547',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Samos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1767',
        'PID' => '4548',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Seriphos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1768',
        'PID' => '4552',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Stratoni',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1769',
        'PID' => '4555',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Thessaloniki',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1770',
        'PID' => '4557',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Volos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1771',
        'PID' => '4560',
        'region_id' => '15',
        'country_id' => '261',
        'name' => 'Yerakini',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1772',
        'PID' => '4562',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Acciaroli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1773',
        'PID' => '4564',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Agropoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1774',
        'PID' => '4569',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Ancona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1775',
        'PID' => '4572',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Anzio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1776',
        'PID' => '4573',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Arbatax',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1777',
        'PID' => '4576',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Augusta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1778',
        'PID' => '4580',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Bagnoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1779',
        'PID' => '4583',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Bari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1780',
        'PID' => '4584',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Barletta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1781',
        'PID' => '4592',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Brindisi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1782',
        'PID' => '4595',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cagliari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1783',
        'PID' => '4597',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cala Gonone Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1784',
        'PID' => '4605',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Capoiale-isola Varano',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1785',
        'PID' => '4609',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Carloforte',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1786',
        'PID' => '4612',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Casalborsetti Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1787',
        'PID' => '4613',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Casamicciola Terme Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1788',
        'PID' => '4616',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Castellammare di Stabia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1789',
        'PID' => '4617',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Castelsardo Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1790',
        'PID' => '4621',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Catania',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1791',
        'PID' => '4623',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cattolica',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1792',
        'PID' => '4628',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cervia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1793',
        'PID' => '4629',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cesenatico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1794',
        'PID' => '4630',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Cetara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1795',
        'PID' => '4633',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Chioggia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1796',
        'PID' => '4639',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Civitavecchia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1797',
        'PID' => '4640',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Colmata Marina Terre Rosse',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1798',
        'PID' => '4641',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Conca Verde',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1799',
        'PID' => '4643',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Crotone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1800',
        'PID' => '4649',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Fiumicino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1801',
        'PID' => '4650',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Follonica',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1802',
        'PID' => '4653',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Gaeta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1803',
        'PID' => '4654',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Gallipoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1804',
        'PID' => '4655',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Gela',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1805',
        'PID' => '4657',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Giannutri',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1806',
        'PID' => '4658',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Giardini',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1807',
        'PID' => '4664',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Gorgona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1808',
        'PID' => '4668',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Imperia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1809',
        'PID' => '4669',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Innamorata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1810',
        'PID' => '4670',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Isca Sullo Ionio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1811',
        'PID' => '4672',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Isola delle Femmine Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1812',
        'PID' => '4674',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'La Caletta Di Siniscola',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1813',
        'PID' => '4675',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'La Maddalena',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1814',
        'PID' => '4676',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'La Maddalena (Cagliari) Assemini Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1815',
        'PID' => '4677',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'La Spezia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1816',
        'PID' => '4686',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Lignano Pineta Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1817',
        'PID' => '4688',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Lipari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1818',
        'PID' => '4689',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Livorno',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1819',
        'PID' => '4692',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Manfredonia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1820',
        'PID' => '4695',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marciana Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1821',
        'PID' => '4698',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marina del Cantone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1822',
        'PID' => '4701',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marina di Carrara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1823',
        'PID' => '4702',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marina di Casal Velino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1824',
        'PID' => '4703',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marina di Grosseto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1825',
        'PID' => '4704',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marina di Massa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1826',
        'PID' => '4706',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marinella Punta Marana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1827',
        'PID' => '4707',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Marsala',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1828',
        'PID' => '4710',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Mazara del Vallo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1829',
        'PID' => '4712',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Messina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1830',
        'PID' => '4713',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Meta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1831',
        'PID' => '4714',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Milazzo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1832',
        'PID' => '4715',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Minturno',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1833',
        'PID' => '4716',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Misano Adriatico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1834',
        'PID' => '4718',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Molfetta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1835',
        'PID' => '4719',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Monfalcone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1836',
        'PID' => '4720',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Monopoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1837',
        'PID' => '4721',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Montalto di Castro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1838',
        'PID' => '4722',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Monte di Procida',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1839',
        'PID' => '4724',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Napoli (Naples)',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1840',
        'PID' => '4728',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Olbia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1841',
        'PID' => '4729',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Olbia La Marina Di Costa Corallina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1842',
        'PID' => '4730',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Oristano',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1843',
        'PID' => '4731',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Ortona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1844',
        'PID' => '4733',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Otranto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1845',
        'PID' => '4735',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Palau Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1846',
        'PID' => '4739',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pantelleria Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1847',
        'PID' => '4741',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Perd\'e Sali Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1848',
        'PID' => '4742',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pesaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1849',
        'PID' => '4743',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pescara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1850',
        'PID' => '4745',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Piano di Sorrento',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1851',
        'PID' => '4746',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pianosa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1852',
        'PID' => '4750',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Polignano a Mare',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1853',
        'PID' => '4752',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Populonia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1854',
        'PID' => '4753',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Portici',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1855',
        'PID' => '4757',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Cesareo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1856',
        'PID' => '4758',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Conte Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1857',
        'PID' => '4760',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Corsini',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1858',
        'PID' => '4761',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Empedocle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1859',
        'PID' => '4762',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Ercole',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1860',
        'PID' => '4764',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Nogaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1861',
        'PID' => '4767',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto San Giorgio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1862',
        'PID' => '4769',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Santo Stefano',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1863',
        'PID' => '4770',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Torres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1864',
        'PID' => '4771',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Venere',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1865',
        'PID' => '4772',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Porto Vesme',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1866',
        'PID' => '4773',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Portoferraio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1867',
        'PID' => '4774',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Portofino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1868',
        'PID' => '4776',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pozzallo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1869',
        'PID' => '4777',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Pozzuoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1870',
        'PID' => '4778',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Priolo Gargallo Melilli Oil Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1871',
        'PID' => '4785',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Quinto al Mare Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1872',
        'PID' => '4788',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Reggio Calabria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1873',
        'PID' => '4789',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Riccione',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1874',
        'PID' => '4793',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Roccella Ionica',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1875',
        'PID' => '4797',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Salerno',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1876',
        'PID' => '4798',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'San Bartolomeo Al Mare Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1877',
        'PID' => '4799',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'San Benedetto del Tronto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1878',
        'PID' => '4800',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'San Cataldo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1879',
        'PID' => '4805',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'San Nicola a Mare',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1880',
        'PID' => '4808',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Sanremo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1881',
        'PID' => '4809',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Sant Agata di Militello',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1882',
        'PID' => '4811',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Santa Margherita Ligure',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1883',
        'PID' => '4812',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Santa Maria di Leuca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1884',
        'PID' => '4815',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Santa Marinella',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1885',
        'PID' => '4816',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Santa Teresa Gallura Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1886',
        'PID' => '4822',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Savona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1887',
        'PID' => '4825',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Scilla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1888',
        'PID' => '4826',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Senigallia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1889',
        'PID' => '4828',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Sibari',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1890',
        'PID' => '4830',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Siracusa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1891',
        'PID' => '4833',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Soverato',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1892',
        'PID' => '4836',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Talamone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1893',
        'PID' => '4837',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Taranto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1894',
        'PID' => '4838',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Taureana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1895',
        'PID' => '4839',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Termini Imerese Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1896',
        'PID' => '4840',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Termoli',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1897',
        'PID' => '4841',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Terracina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1898',
        'PID' => '4842',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Torre Annunziata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1899',
        'PID' => '4844',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Torre del Greco',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1900',
        'PID' => '4846',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Torre Pali Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1901',
        'PID' => '4847',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Torre San Gennaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1902',
        'PID' => '4851',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Trapani',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1903',
        'PID' => '4852',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Tricase Porto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1904',
        'PID' => '4853',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Trieste',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1905',
        'PID' => '4854',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Tropea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1906',
        'PID' => '4858',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Vasto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1907',
        'PID' => '4862',
        'region_id' => '15',
        'country_id' => '262',
        'name' => 'Viareggio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1908',
        'PID' => '4872',
        'region_id' => '15',
        'country_id' => '264',
        'name' => 'Bar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1909',
        'PID' => '4875',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Angra do Heroismo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1910',
        'PID' => '4877',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Aveiro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1911',
        'PID' => '4878',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Aveiro Marina da Costa Nova',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1912',
        'PID' => '4882',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Canical Quinta do Lorde Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1913',
        'PID' => '4886',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Esposende Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1914',
        'PID' => '4887',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Faro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1915',
        'PID' => '4889',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Figueira Da Foz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1916',
        'PID' => '4890',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Funchal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1917',
        'PID' => '4892',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Horta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1918',
        'PID' => '4894',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Lagos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1919',
        'PID' => '4895',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Lajes Das Flores',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1920',
        'PID' => '4896',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Lajes Do Pico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1921',
        'PID' => '4898',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Leixoes Marina Porto Atlantico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1922',
        'PID' => '4900',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Madalena',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1923',
        'PID' => '4906',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Ponta Delgada',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1924',
        'PID' => '4908',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Porto Martins',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1925',
        'PID' => '4909',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Porto Santo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1926',
        'PID' => '4912',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Praia Da Vitoria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1927',
        'PID' => '4918',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Santo Amaro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1928',
        'PID' => '4919',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Setubal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1929',
        'PID' => '4920',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Sines',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1930',
        'PID' => '4924',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Viana do Castelo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1931',
        'PID' => '4927',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Vila Do Porto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1932',
        'PID' => '4933',
        'region_id' => '15',
        'country_id' => '265',
        'name' => 'Vila Real de Santo Antonio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1933',
        'PID' => '4937',
        'region_id' => '15',
        'country_id' => '267',
        'name' => 'Koper',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1934',
        'PID' => '4938',
        'region_id' => '15',
        'country_id' => '267',
        'name' => 'Piran',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1935',
        'PID' => '4939',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'A Coruna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1936',
        'PID' => '4943',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Adra',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1937',
        'PID' => '4946',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Aguilas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1938',
        'PID' => '4949',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Alcanar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1939',
        'PID' => '4951',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Alcudia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1940',
        'PID' => '4953',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Algeciras',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1941',
        'PID' => '4955',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Algeciras Real Club Nautico de Algeciras',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1942',
        'PID' => '4956',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Alicante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1943',
        'PID' => '4958',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Alicante Real Club de Regatas de Alicante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1944',
        'PID' => '4959',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Alicante Varadero Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1945',
        'PID' => '4960',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Almeria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1946',
        'PID' => '4962',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Almerimar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1947',
        'PID' => '4963',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Altea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1948',
        'PID' => '4967',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Arinaga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1949',
        'PID' => '4968',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Armintza',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1950',
        'PID' => '4969',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Arrecife',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1951',
        'PID' => '4970',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Arteixo Puerto Exterior de A Coruna',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1952',
        'PID' => '4972',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Aviles',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1953',
        'PID' => '4977',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Barbate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1954',
        'PID' => '4978',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Barcelona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1955',
        'PID' => '4980',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Barcelona Port Olimpic',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1956',
        'PID' => '4982',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Benicarlo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1957',
        'PID' => '4984',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Bermeo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1958',
        'PID' => '4985',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Bilbao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1959',
        'PID' => '4998',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Cadiz Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1960',
        'PID' => '5005',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Caleta del Sebo Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1961',
        'PID' => '5006',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Calle de Vallcarca Port Industrial',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1962',
        'PID' => '5009',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Calpe Real Club Nautico',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1963',
        'PID' => '5010',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Camarinas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1964',
        'PID' => '5016',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Candelaria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1965',
        'PID' => '5020',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Carino',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1966',
        'PID' => '5027',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Castellon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1967',
        'PID' => '5028',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Castellon Real Club Nautico de',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1968',
        'PID' => '5030',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Cedeira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1969',
        'PID' => '5032',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Ceuta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1970',
        'PID' => '5037',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Club Nautico Santa Pola',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1971',
        'PID' => '5040',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Combarro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1972',
        'PID' => '5041',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Comillas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1973',
        'PID' => '5042',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Conil de la Frontera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1974',
        'PID' => '5048',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'de Testal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1975',
        'PID' => '5054',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Denia Marina El Portet de Denia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1976',
        'PID' => '5064',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Perello',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1977',
        'PID' => '5065',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Port de la Selva',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1978',
        'PID' => '5066',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Puerto De Santa Maria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1979',
        'PID' => '5067',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Puerto De Santa Maria Puerto Sherry',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1980',
        'PID' => '5071',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Rompido Marina San Miguel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1981',
        'PID' => '5073',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'El Terron',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1982',
        'PID' => '5075',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Escarabote',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1983',
        'PID' => '5079',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Ferrol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1984',
        'PID' => '5087',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Gandia Real Club Nautico de Gandia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1985',
        'PID' => '5091',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Getaria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1986',
        'PID' => '5093',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Gijon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1987',
        'PID' => '5096',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Guadacorte Endesa Puerto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1988',
        'PID' => '5097',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Guardamar del Segura Marina De Las Dunas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1989',
        'PID' => '5099',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Hondarribia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1990',
        'PID' => '5100',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Huelva',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1991',
        'PID' => '5103',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Isla Cristina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1992',
        'PID' => '5109',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Herradura Puerto Marina del Este',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1993',
        'PID' => '5110',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Linea de la Concepcion Alcaidesa Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1994',
        'PID' => '5111',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La LÃ­nea de la Concepcion Puerto Atunara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1995',
        'PID' => '5113',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Manga Puerto Deportivo Tomas Maestre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1996',
        'PID' => '5114',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Playa de Arguineguin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1997',
        'PID' => '5116',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Restinga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1998',
        'PID' => '5117',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'La Savina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '1999',
        'PID' => '5119',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'L\'Ametlla de Mar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2000',
        'PID' => '5120',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'L\'Ametlla de Mar Club Nautic',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2001',
        'PID' => '5121',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'L\'Ampolla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2002',
        'PID' => '5122',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Laredo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2003',
        'PID' => '5127',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Las Palmas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2004',
        'PID' => '5128',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Lastres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2005',
        'PID' => '5130',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Lekeitio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2006',
        'PID' => '5136',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Llanca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2007',
        'PID' => '5140',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Los Cristianos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2008',
        'PID' => '5141',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Los Nietos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2009',
        'PID' => '5145',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Malaga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2010',
        'PID' => '5150',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Mar de Cristal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2011',
        'PID' => '5153',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Marbella Puerto Banus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2012',
        'PID' => '5154',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Marin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2013',
        'PID' => '5157',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Mazagon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2014',
        'PID' => '5159',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Miengo Puerto De La Pozona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2015',
        'PID' => '5165',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Motril',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2016',
        'PID' => '5166',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Motril Marina Park Motril',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2017',
        'PID' => '5174',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'O Porto de Corme',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2018',
        'PID' => '5175',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'O Porto de Espasante',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2019',
        'PID' => '5180',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Oropesa del Mar Club Nautico de',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2020',
        'PID' => '5183',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Palamos',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2021',
        'PID' => '5185',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Palma de Mallorca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2022',
        'PID' => '5186',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Palmeira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2023',
        'PID' => '5190',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Peirao de Sardineiro',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2024',
        'PID' => '5191',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'PenÃ­scola',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2025',
        'PID' => '5201',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Plentzia Puerto De Plencia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2026',
        'PID' => '5203',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Pontevedra',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2027',
        'PID' => '5204',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Pontevedra Club Naval de',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2028',
        'PID' => '5205',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Port Balis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2029',
        'PID' => '5210',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Portocelo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2030',
        'PID' => '5213',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Premia de Mar Marina Port',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2031',
        'PID' => '5217',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de la Cruz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2032',
        'PID' => '5218',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de la Estaca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2033',
        'PID' => '5219',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de la San Carlos de la Rapita',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2034',
        'PID' => '5220',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de las Nieves',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2035',
        'PID' => '5222',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de Mogan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2036',
        'PID' => '5223',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de San Cibrao',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2037',
        'PID' => '5224',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de San Jose',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2038',
        'PID' => '5225',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de San Sebastian de La Gomera',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2039',
        'PID' => '5227',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de Santiago',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2040',
        'PID' => '5229',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto de Vinaros',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2041',
        'PID' => '5230',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto del Rosario',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2042',
        'PID' => '5232',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto Deportivo Marina De Santander',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2043',
        'PID' => '5233',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Puerto Rico Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2044',
        'PID' => '5241',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Ribadeo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2045',
        'PID' => '5243',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Ribeira',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2046',
        'PID' => '5248',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Rosas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2047',
        'PID' => '5249',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Rota',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2048',
        'PID' => '5252',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Sagunto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2049',
        'PID' => '5253',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Salinetas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2050',
        'PID' => '5255',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'San Carlos de la Rapita Sant Carles Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2051',
        'PID' => '5259',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'San Fernando Naval Station of La Carraca',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2052',
        'PID' => '5262',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'San Pedro del Pinatar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2053',
        'PID' => '5264',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'San Sebastian Spain',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2054',
        'PID' => '5268',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Sant Feliu de Guixols',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2055',
        'PID' => '5270',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Santa Cruz de la Palma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2056',
        'PID' => '5271',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Santa Cruz de Tenerife Puertos de Tenerife',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2057',
        'PID' => '5273',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Santa Pola Marina Miramar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2058',
        'PID' => '5274',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Santander',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2059',
        'PID' => '5275',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Santona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2060',
        'PID' => '5278',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Seville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2061',
        'PID' => '5280',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Soller',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2062',
        'PID' => '5286',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Taragona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2063',
        'PID' => '5289',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Tarragona',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2064',
        'PID' => '5293',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Torredembarra',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2065',
        'PID' => '5294',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Torrevieja',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2066',
        'PID' => '5295',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Torrevieja Marina Internacional',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2067',
        'PID' => '5296',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Torrevieja Marina Salinas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2068',
        'PID' => '5298',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Valencia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2069',
        'PID' => '5300',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Vigo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2070',
        'PID' => '5301',
        'region_id' => '15',
        'country_id' => '268',
        'name' => 'Vilagarcia de Arousa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2071',
        'PID' => '5314',
        'region_id' => '16',
        'country_id' => '270',
        'name' => 'Antwerp',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2072',
        'PID' => '5315',
        'region_id' => '16',
        'country_id' => '270',
        'name' => 'Brussels',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2073',
        'PID' => '5316',
        'region_id' => '16',
        'country_id' => '270',
        'name' => 'Ghent',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2074',
        'PID' => '5319',
        'region_id' => '16',
        'country_id' => '270',
        'name' => 'Nieuwpoort',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2075',
        'PID' => '5320',
        'region_id' => '16',
        'country_id' => '270',
        'name' => 'Osstende',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2076',
        'PID' => '5324',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ambes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2077',
        'PID' => '5325',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Antibes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2078',
        'PID' => '5326',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Antibes Port de la Salis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2079',
        'PID' => '5331',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Armissan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2080',
        'PID' => '5335',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Audierne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2081',
        'PID' => '5337',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bangor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2082',
        'PID' => '5341',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Basse Indre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2083',
        'PID' => '5343',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bastia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2084',
        'PID' => '5344',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bayonne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2085',
        'PID' => '5351',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Blaye',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2086',
        'PID' => '5352',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bonifacio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2087',
        'PID' => '5354',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bonnieres sur Seine',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2088',
        'PID' => '5355',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Bordeaux',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2089',
        'PID' => '5357',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Boulogne-sur-Mer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2090',
        'PID' => '5363',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Calais',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2091',
        'PID' => '5365',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Calvi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2092',
        'PID' => '5368',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Cannes',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2093',
        'PID' => '5369',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Cannes Port Pierre Canto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2094',
        'PID' => '5380',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Concarneau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2095',
        'PID' => '5385',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Coueron',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2096',
        'PID' => '5389',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Deauville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2097',
        'PID' => '5390',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Dieppe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2098',
        'PID' => '5393',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Douarnenez',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2099',
        'PID' => '5395',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ensues-la-Redonne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2100',
        'PID' => '5401',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Fecamp',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2101',
        'PID' => '5407',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Galeria',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2102',
        'PID' => '5408',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Gennevilliers',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2103',
        'PID' => '5409',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Girolata',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2104',
        'PID' => '5411',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Granville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2105',
        'PID' => '5412',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Gravelines',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2106',
        'PID' => '5413',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Gravenchon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2107',
        'PID' => '5423',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Hennebont',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2108',
        'PID' => '5425',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Honfleur',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2109',
        'PID' => '5429',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ile de Saint-Nicolas',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2110',
        'PID' => '5434',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ile Rousse',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2111',
        'PID' => '5435',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ile-Molene',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2112',
        'PID' => '5437',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Juan-les-Pins Port du Crouton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2113',
        'PID' => '5438',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Juan-les-Pins Port Gallice',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2114',
        'PID' => '5439',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'La Ciotat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2115',
        'PID' => '5442',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'La Mede',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2116',
        'PID' => '5444',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'La Pallice',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2117',
        'PID' => '5447',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'La Rochelle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2118',
        'PID' => '5449',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'La Trinite sur Mer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2119',
        'PID' => '5452',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Landeda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2120',
        'PID' => '5453',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Landerneau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2121',
        'PID' => '5463',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Le Palais',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2122',
        'PID' => '5464',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Le Pouliguen Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2123',
        'PID' => '5465',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Le Pradet Port des Oursinieres au Pradet',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2124',
        'PID' => '5466',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Le Treport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2125',
        'PID' => '5467',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Le Verdon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2126',
        'PID' => '5470',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Les Sables d\'Olonne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2127',
        'PID' => '5474',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Libourne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2128',
        'PID' => '5481',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Lorient',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2129',
        'PID' => '5485',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Mandelieu-la-Napoule Port de la Rague',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2130',
        'PID' => '5487',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Marseillan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2131',
        'PID' => '5488',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Marseille',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2132',
        'PID' => '5489',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Marseille Port de la Pointe Rouge',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2133',
        'PID' => '5491',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Menton Port Municipal de Menton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2134',
        'PID' => '5496',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Morlaix',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2135',
        'PID' => '5497',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Nanterre',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2136',
        'PID' => '5498',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Nantes - Saint Nazaire',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2137',
        'PID' => '5499',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Nice',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2138',
        'PID' => '5500',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Noirmoutier-en-I\'lle Port of Herbaudiere',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2139',
        'PID' => '5503',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Paimpol',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2140',
        'PID' => '5504',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Palavas-les-Flots',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2141',
        'PID' => '5505',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Pauillac',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2142',
        'PID' => '5508',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Petit Couronne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2143',
        'PID' => '5512',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Pontrieux',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2144',
        'PID' => '5514',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Pornichet Marina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2145',
        'PID' => '5516',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Port de Bouc',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2146',
        'PID' => '5517',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Port La Nouvelle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2147',
        'PID' => '5518',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Port Leucate',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2148',
        'PID' => '5519',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Port St Louis du Rhone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2149',
        'PID' => '5520',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Port Vendres',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2150',
        'PID' => '5521',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Porto',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2151',
        'PID' => '5522',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Porto Vecchio',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2152',
        'PID' => '5528',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Robine',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2153',
        'PID' => '5529',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Rochefort',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2154',
        'PID' => '5539',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Saint Valery-sur-Somme',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2155',
        'PID' => '5542',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Saint-Cast',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2156',
        'PID' => '5548',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Sainte-Marine',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2157',
        'PID' => '5554',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Saint-Malo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2158',
        'PID' => '5559',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Saint-Raphael',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2159',
        'PID' => '5561',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Saint-Raphael Le Port de Boulouris',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2160',
        'PID' => '5564',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'San Ciprianu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2161',
        'PID' => '5570',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Sauzon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2162',
        'PID' => '5571',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Sete',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2163',
        'PID' => '5578',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Tonnay-Charente',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2164',
        'PID' => '5581',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Treguier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2165',
        'PID' => '5582',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Ushant',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2166',
        'PID' => '5583',
        'region_id' => '16',
        'country_id' => '271',
        'name' => 'Valence Port de l\'Eperviere',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2167',
        'PID' => '5589',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Bamberg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2168',
        'PID' => '5592',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Brake',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2169',
        'PID' => '5595',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Bremen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2170',
        'PID' => '5596',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Bremerhaven',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2171',
        'PID' => '5598',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Brunsbuttel Elbeharbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2172',
        'PID' => '5599',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Busum',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2173',
        'PID' => '5600',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Butzfleth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2174',
        'PID' => '5609',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Eckernforde',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2175',
        'PID' => '5610',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Elsfleth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2176',
        'PID' => '5611',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Emden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2177',
        'PID' => '5612',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Flensburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2178',
        'PID' => '5614',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Gluckstadt',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2179',
        'PID' => '5616',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Hamburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2180',
        'PID' => '5617',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Hamelin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2181',
        'PID' => '5622',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Havelberg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2182',
        'PID' => '5623',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Heiligenhafen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2183',
        'PID' => '5627',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Horstel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2184',
        'PID' => '5628',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Husum',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2185',
        'PID' => '5629',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Itzehoe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2186',
        'PID' => '5630',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Kappeln',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2187',
        'PID' => '5635',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Kiel',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2188',
        'PID' => '5639',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Leer',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2189',
        'PID' => '5641',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Ludinghausen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2190',
        'PID' => '5643',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Luebeck',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2191',
        'PID' => '5646',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Mannheim',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2192',
        'PID' => '5650',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Neuhaus',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2193',
        'PID' => '5652',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Neustadt',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2194',
        'PID' => '5653',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Nordenham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2195',
        'PID' => '5655',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Oldenburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2196',
        'PID' => '5658',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Orth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2197',
        'PID' => '5660',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Ostermoor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2198',
        'PID' => '5661',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Papenburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2199',
        'PID' => '5663',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Rathenow',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2200',
        'PID' => '5664',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Rendsburg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2201',
        'PID' => '5666',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Rostock',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2202',
        'PID' => '5668',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Sassnitz',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2203',
        'PID' => '5673',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Stadersand',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2204',
        'PID' => '5674',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Stralsund',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2205',
        'PID' => '5681',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Weserport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2206',
        'PID' => '5682',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Wilhelmshaven',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2207',
        'PID' => '5683',
        'region_id' => '16',
        'country_id' => '272',
        'name' => 'Wismar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2208',
        'PID' => '5689',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Alkmaar',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2209',
        'PID' => '5690',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Amsterdam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2210',
        'PID' => '5692',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Brouwershaven Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2211',
        'PID' => '5693',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Delfzijl',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2212',
        'PID' => '5694',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Den Helder',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2213',
        'PID' => '5695',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Dordrecht',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2214',
        'PID' => '5696',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Eemshaven',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2215',
        'PID' => '5699',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Harlingen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2216',
        'PID' => '5700',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Hellevoetsluis',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2217',
        'PID' => '5701',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Maastricht',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2218',
        'PID' => '5704',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Rotterdam',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2219',
        'PID' => '5709',
        'region_id' => '16',
        'country_id' => '274',
        'name' => 'Vlaardingen',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2220',
        'PID' => '5721',
        'region_id' => '17',
        'country_id' => '277',
        'name' => 'English Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2221',
        'PID' => '5722',
        'region_id' => '17',
        'country_id' => '278',
        'name' => 'Kwajalein',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2222',
        'PID' => '5724',
        'region_id' => '17',
        'country_id' => '279',
        'name' => 'Dekehtik Pohnpei Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2223',
        'PID' => '5728',
        'region_id' => '17',
        'country_id' => '281',
        'name' => 'Saipan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2224',
        'PID' => '5729',
        'region_id' => '17',
        'country_id' => '281',
        'name' => 'Tinian',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2225',
        'PID' => '5730',
        'region_id' => '17',
        'country_id' => '282',
        'name' => 'Johnston Atoll',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2226',
        'PID' => '5731',
        'region_id' => '17',
        'country_id' => '282',
        'name' => 'Midway Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2227',
        'PID' => '5732',
        'region_id' => '17',
        'country_id' => '282',
        'name' => 'Wake Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2228',
        'PID' => '5734',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Abbot Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2229',
        'PID' => '5736',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Airlie Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2230',
        'PID' => '5737',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Albany',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2231',
        'PID' => '5738',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Ardossan',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2232',
        'PID' => '5739',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Ballast Head',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2233',
        'PID' => '5744',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Botany Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2234',
        'PID' => '5746',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Brisbane',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2235',
        'PID' => '5747',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Broome',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2236',
        'PID' => '5748',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Bunbury',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2237',
        'PID' => '5749',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Bundaberg',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2238',
        'PID' => '5751',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Burnie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2239',
        'PID' => '5753',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Cairns Seaport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2240',
        'PID' => '5754',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Cape Cuvier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2241',
        'PID' => '5755',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Cape Flattery',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2242',
        'PID' => '5757',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Carnarvon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2243',
        'PID' => '5763',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Dampier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2244',
        'PID' => '5764',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Darwin',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2245',
        'PID' => '5766',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Devonport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2246',
        'PID' => '5769',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Eden',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2247',
        'PID' => '5770',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Esperance',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2248',
        'PID' => '5775',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Geelong',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2249',
        'PID' => '5777',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Geraldton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2250',
        'PID' => '5778',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Gladstone',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2251',
        'PID' => '5780',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Hastings',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2252',
        'PID' => '5781',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Hay Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2253',
        'PID' => '5782',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Hobart',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2254',
        'PID' => '5784',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Karumba',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2255',
        'PID' => '5785',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Kingscote',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2256',
        'PID' => '5786',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Klein Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2257',
        'PID' => '5788',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Kwinana',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2258',
        'PID' => '5791',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Lucinda',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2259',
        'PID' => '5794',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Melbourne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2260',
        'PID' => '5795',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Milner Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2261',
        'PID' => '5797',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Newcastle',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2262',
        'PID' => '5800',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Perth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2263',
        'PID' => '5802',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Point Murat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2264',
        'PID' => '5803',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Alma',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2265',
        'PID' => '5805',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Bonython',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2266',
        'PID' => '5806',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Giles',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2267',
        'PID' => '5807',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Hedland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2268',
        'PID' => '5808',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Huon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2269',
        'PID' => '5809',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Kembla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2270',
        'PID' => '5810',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Latta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2271',
        'PID' => '5811',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Lincoln',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2272',
        'PID' => '5812',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port of Port Walcott',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2273',
        'PID' => '5813',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Port Pirie',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2274',
        'PID' => '5815',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Portland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2275',
        'PID' => '5818',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Risdon',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2276',
        'PID' => '5819',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Rockhampton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2277',
        'PID' => '5821',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Smithton',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2278',
        'PID' => '5823',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Stanley',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2279',
        'PID' => '5825',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Sydney',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2280',
        'PID' => '5826',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Thevenard',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2281',
        'PID' => '5827',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Thursday Island',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2282',
        'PID' => '5828',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Townsville',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2283',
        'PID' => '5832',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Useless Loop',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2284',
        'PID' => '5833',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Wallaroo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2285',
        'PID' => '5834',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Weipa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2286',
        'PID' => '5836',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Whyalla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2287',
        'PID' => '5838',
        'region_id' => '18',
        'country_id' => '284',
        'name' => 'Wyndham',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2288',
        'PID' => '5840',
        'region_id' => '18',
        'country_id' => '285',
        'name' => 'Avatiu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2289',
        'PID' => '5842',
        'region_id' => '18',
        'country_id' => '286',
        'name' => 'Lautoka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2290',
        'PID' => '5843',
        'region_id' => '18',
        'country_id' => '286',
        'name' => 'Levuka',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2291',
        'PID' => '5844',
        'region_id' => '18',
        'country_id' => '286',
        'name' => 'Savusavu',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2292',
        'PID' => '5845',
        'region_id' => '18',
        'country_id' => '286',
        'name' => 'Suva',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2293',
        'PID' => '5848',
        'region_id' => '18',
        'country_id' => '287',
        'name' => 'Papeete',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2294',
        'PID' => '5850',
        'region_id' => '18',
        'country_id' => '287',
        'name' => 'Taiohae Harbor',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2295',
        'PID' => '5851',
        'region_id' => '18',
        'country_id' => '287',
        'name' => 'Uturoa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2296',
        'PID' => '5853',
        'region_id' => '18',
        'country_id' => '288',
        'name' => 'Babouillat',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2297',
        'PID' => '5854',
        'region_id' => '18',
        'country_id' => '288',
        'name' => 'Baie Ugue',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2298',
        'PID' => '5857',
        'region_id' => '18',
        'country_id' => '288',
        'name' => 'Noumea',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2299',
        'PID' => '5860',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Akaroa Harbour',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2300',
        'PID' => '5861',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Auckland',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2301',
        'PID' => '5862',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Bluff',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2302',
        'PID' => '5864',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Gisborne',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2303',
        'PID' => '5865',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Greymouth',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2304',
        'PID' => '5868',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Napier',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2305',
        'PID' => '5869',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Nelson',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2306',
        'PID' => '5872',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Opua',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2307',
        'PID' => '5875',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Taharoa Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2308',
        'PID' => '5877',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Tauranga',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2309',
        'PID' => '5880',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Wanganui',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2310',
        'PID' => '5881',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Wellington',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2311',
        'PID' => '5882',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Westport',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2312',
        'PID' => '5883',
        'region_id' => '18',
        'country_id' => '289',
        'name' => 'Whakaaropai Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2313',
        'PID' => '5884',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Aitape',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2314',
        'PID' => '5887',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Bialla',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2315',
        'PID' => '5889',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Daru',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2316',
        'PID' => '5890',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Kavieng',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2317',
        'PID' => '5891',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Kieta',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2318',
        'PID' => '5892',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Kimbe',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2319',
        'PID' => '5893',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Kumul Marine Terminal',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2320',
        'PID' => '5894',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Lae',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2321',
        'PID' => '5895',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Lorengau',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2322',
        'PID' => '5896',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Madang',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2323',
        'PID' => '5897',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Oro Bay',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2324',
        'PID' => '5898',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Port Moresby',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2325',
        'PID' => '5900',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Samarai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2326',
        'PID' => '5901',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Vanimo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2327',
        'PID' => '5902',
        'region_id' => '18',
        'country_id' => '290',
        'name' => 'Wewak',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2328',
        'PID' => '5903',
        'region_id' => '18',
        'country_id' => '291',
        'name' => 'Apia',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2329',
        'PID' => '5907',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Gizo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2330',
        'PID' => '5908',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Honiara',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2331',
        'PID' => '5911',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Pakera Point',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2332',
        'PID' => '5913',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Ringi Cove',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2333',
        'PID' => '5915',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Tulagi',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2334',
        'PID' => '5917',
        'region_id' => '18',
        'country_id' => '292',
        'name' => 'Yandina',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2335',
        'PID' => '5922',
        'region_id' => '18',
        'country_id' => '294',
        'name' => 'Nukualofa',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2336',
        'PID' => '5923',
        'region_id' => '18',
        'country_id' => '294',
        'name' => 'Pangai',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2337',
        'PID' => '5925',
        'region_id' => '18',
        'country_id' => '296',
        'name' => 'Port Vila',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
      [
        'id' => '2338',
        'PID' => '5926',
        'region_id' => '18',
        'country_id' => '296',
        'name' => 'Santo',
        'status' => '1',
        'created_at' => now(),
        'updated_at' => now()
      ],
    ]);
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
  }
}
