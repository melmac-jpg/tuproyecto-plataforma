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
        //$client->setSubject('backend02tuproyecto@gmail.com');
        $service =  Google::make('calendar');

    

        // Print the next 10 events on the user's calendar.
        $calendarId = 'backend02tuproyecto@gmail.com';
        $optParams = array(
        'maxResults' => 10,
        'orderBy' => 'startTime',
        'singleEvents' => true,
        'timeMin' => date('c'),
        );

        // $event = $service->events->quickAdd(
        //     $calendarId,
        //     'Other Appointment at Somewhere on June 3rd 10am-10:25am');
        

        
        // start event datetime
        $eventDateTimeStart =  Google::make('calendar_eventdatetime');
        $eventDateTimeStart->setDateTime('2020-05-01T17:00:00-07:00');
        
        // end event datetime
        $eventDateTimeEnd =  Google::make('calendar_eventdatetime');
        $eventDateTimeEnd->setDateTime('2020-05-01T17:01:00-07:00');;
        
        // event attendee 
        $eventAtendee =  Google::make('calendar_eventattendee');
        $eventAtendee->setEmail('refo44@gmail.com');

        $eventAtendeesList = [$eventAtendee];
        $events = [];
        try {
            $results = $service->events->listEvents($calendarId, $optParams);

            $events = $results->getItems();

        } catch (Exception $e) {
            dd($e->getMessage());
        }

        $count =  !empty($events) ? count($events) : 0 ; 

        // $event 
        $event =  Google::make('calendar_event');
        $event->setSummary('Appointment at Somewhere ' . $count);
        $event->setLocation('Appointment at Somewhere ' . $count);
        $event->setDescription("Another chance to hear more about Google's developer products.");
        $event->setStart($eventDateTimeStart);
        $event->setEnd($eventDateTimeEnd);
        $event->setRecurrence('RRULE:FREQ=DAILY;COUNT=2');
        //$event->setAttendees($eventAtendeesList);
        
        $this->info(sprintf("Summary: %s\n", $event->getSummary()));
        $this->info(sprintf("Location: %s\n", $event->getLocation()));
        $this->info(sprintf("Description: %s\n", $event->getDescription()));
        $this->info(sprintf("start: %s\n", $event->start->getDateTime()));
        $this->info(sprintf("end: %s\n", $event->end->getDateTime()));
        $this->info(sprintf("recurrence: %s\n",  $event->getRecurrence()));
        $this->info("OK");
        
     
       
        $event = $service->events->insert($calendarId, $event);
        $this->info('Event created: %s\n', $event->htmlLink);
        try {

        $conference =  Google::make('calendar_conferencedata');
        $conferenceRequest =  Google::make('calendar_createconferencerequest');
        $conferenceRequest->setRequestId('randomString12345');
        $conference->setCreateRequest($conferenceRequest);
        $event->setConferenceData($conference);
        $event = $service->events->patch($calendarId, $event->id, $event, ['conferenceDataVersion' => 1]);

        $this->info(sprintf('<br>Conference created: %s', $event->hangoutLink));
        
            $results = $service->events->listEvents($calendarId, $optParams);

            $events = $results->getItems();

        } catch (Exception $e) {
            dd($e->getMessage());
        }

   
       
        if (empty($events)) {
            $this->info("No upcoming events found.\n");
        } else {
            $this->info("Upcoming events:\n");
            foreach ($events as $event) {
                $start = $event->start->dateTime;
                if (empty($start)) {
                    $start = $event->start->date;
                }
                $m = sprintf("%s (%s)\n", $event->getSummary(), $start);

                $this->info($m);
            }
        }

// https://cloud.google.com/docs/authentication/production
  
      $this->info('Google Calendar List completed!');
  
    }

  }