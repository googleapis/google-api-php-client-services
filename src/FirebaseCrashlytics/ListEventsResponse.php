<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\FirebaseCrashlytics;

class ListEventsResponse extends \Google\Collection
{
  protected $collection_key = 'events';
  protected $eventsType = Event::class;
  protected $eventsDataType = 'array';
  /**
   * A pagination token to retrieve the next page of events. The next page will
   * have earlier or later events depending on the request's ordering. If this
   * field is not present, there are no subsequent events.
   *
   * @var string
   */
  public $nextPageToken;

  /**
   * Returns one element per retained event, in descending order by event
   * timestamp. On mobile apps, high-volume issues return a representative
   * sample of retained events rather than every processed event.
   *
   * @param Event[] $events
   */
  public function setEvents($events)
  {
    $this->events = $events;
  }
  /**
   * @return Event[]
   */
  public function getEvents()
  {
    return $this->events;
  }
  /**
   * A pagination token to retrieve the next page of events. The next page will
   * have earlier or later events depending on the request's ordering. If this
   * field is not present, there are no subsequent events.
   *
   * @param string $nextPageToken
   */
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  /**
   * @return string
   */
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ListEventsResponse::class, 'Google_Service_FirebaseCrashlytics_ListEventsResponse');
