<?php
namespace App\Console\Commands\GoogleApi;
use Illuminate\Console\Command;
use Carbon\Carbon;

use URL, DB, Log, Google;

  class MakeCalendarConference extends Command
  {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'googleapi:makecalendarconference';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List events GoogleCalendar';
    private $index = null;
    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
      
      parent::__construct();
    }
    /**
     * Execute the console command.
     *
     * @return mixed
     * 
     */
    public function handle()
    {
  
        $client = Google::getClient();
        $service =  Google::make('Calendar');

    

        // Print the next 10 events on the user's calendar.
        $calendarId = 'laravel-calendar@quickstart-1587999455219.iam.gserviceaccount.com';
        $optParams = array(
        'maxResults' => 10,
        'orderBy' => 'startTime',
        'singleEvents' => true,
        'timeMin' => date('c'),
        );       

        
        // start event datetime
        // $start = '2020-05-05T17:00:00-07:00';
        $start =  Carbon::now()->toIso8601String();
        $eventDateTimeStart =  Google::make('Calendar_EventDateTime');
        $eventDateTimeStart->setDateTime($start);
        
        // end event datetime
        // $end = '2020-05-05T17:01:00-07:00';
        $end =  Carbon::now()->addHour()->toIso8601String();
        $eventDateTimeEnd =  Google::make('Calendar_EventDateTime');
        $eventDateTimeEnd->setDateTime($end);;
        
        $events = [];
        try {
            $results = $service->events->listEvents($calendarId, $optParams);

            $events = $results->getItems();

        } catch (Exception $e) {
            dd($e->getMessage());
        }

        $count =  !empty($events) ? count($events) : 0 ; 

        // $event 
        $event =  Google::make('Calendar_Event');
        $event->setSummary('VideoConference start at ' . $start);
        $event->setLocation('VideoConference');
        $event->setDescription("VideoConference");
        $event->setStart($eventDateTimeStart);
        $event->setEnd($eventDateTimeEnd);
        
        $this->info(sprintf("Summary: %s\n", $event->getSummary()));
        $this->info(sprintf("Location: %s\n", $event->getLocation()));
        $this->info(sprintf("Description: %s\n", $event->getDescription()));
        $this->info(sprintf("start: %s\n", $event->start->getDateTime()));
        $this->info(sprintf("end: %s\n", $event->end->getDateTime()));
        
        $response = '';
     
        try {
            $event = $service->events->insert($calendarId, $event);
            $this->info('Event Link: '.$event->htmlLink);
        } catch (Exception $e) {
            dd($e->getMessage());
        }

        try {

          $conferenceSolutionKey =  Google::make('Calendar_ConferenceSolutionKey');
          $conferenceSolutionKey->setType('eventHangout');
          //$conferenceSolution =  Google::make('Calendar_ConferenceSolution');
          //$conferenceSolution->setKey($conferenceSolutionKey);
          $conference =  Google::make('Calendar_ConferenceData');
          $conferenceRequest =  Google::make('Calendar_CreateConferenceRequest');
          $conferenceRequest->setRequestId('randomString12345');
          $conferenceRequest->setConferenceSolutionKey($conferenceSolutionKey);
          $conference->setCreateRequest($conferenceRequest);
          $event->setConferenceData($conference);
          $event = $service->events->patch($calendarId, $event->id, $event, ['conferenceDataVersion' => 1]);

          $this->info(sprintf('<br>Conference created: %s', $event->hangoutLink));
      

      } catch (Exception $e) {
          dd($e->getMessage());
      }


        return $response;
    }

  }