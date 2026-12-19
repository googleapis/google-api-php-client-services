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

namespace Google\Service\CloudComposer;

class ScheduledHibernationConfig extends \Google\Collection
{
  protected $collection_key = 'resumptionSchedules';
  /**
   * Optional. Whether hibernating and resuming the environment on a schedule is
   * enabled.
   *
   * @var bool
   */
  public $enabled;
  /**
   * Optional. The cron expressions representing the times when the environment
   * will automatically hibernate, entering the `HIBERNATED` state.
   *
   * @var string[]
   */
  public $hibernationSchedules;
  /**
   * Optional. The cron expressions representing the times when the environment
   * will automatically resume, entering the `RUNNING` state.
   *
   * @var string[]
   */
  public $resumptionSchedules;
  /**
   * Optional. Time zone that sets the context to interpret the schedule
   * expressions. Expected format is "UTC+05", "UTC-03", etc.
   *
   * @var string
   */
  public $timeZone;

  /**
   * Optional. Whether hibernating and resuming the environment on a schedule is
   * enabled.
   *
   * @param bool $enabled
   */
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  /**
   * @return bool
   */
  public function getEnabled()
  {
    return $this->enabled;
  }
  /**
   * Optional. The cron expressions representing the times when the environment
   * will automatically hibernate, entering the `HIBERNATED` state.
   *
   * @param string[] $hibernationSchedules
   */
  public function setHibernationSchedules($hibernationSchedules)
  {
    $this->hibernationSchedules = $hibernationSchedules;
  }
  /**
   * @return string[]
   */
  public function getHibernationSchedules()
  {
    return $this->hibernationSchedules;
  }
  /**
   * Optional. The cron expressions representing the times when the environment
   * will automatically resume, entering the `RUNNING` state.
   *
   * @param string[] $resumptionSchedules
   */
  public function setResumptionSchedules($resumptionSchedules)
  {
    $this->resumptionSchedules = $resumptionSchedules;
  }
  /**
   * @return string[]
   */
  public function getResumptionSchedules()
  {
    return $this->resumptionSchedules;
  }
  /**
   * Optional. Time zone that sets the context to interpret the schedule
   * expressions. Expected format is "UTC+05", "UTC-03", etc.
   *
   * @param string $timeZone
   */
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  /**
   * @return string
   */
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ScheduledHibernationConfig::class, 'Google_Service_CloudComposer_ScheduledHibernationConfig');
