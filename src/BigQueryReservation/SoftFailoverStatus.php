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

namespace Google\Service\BigQueryReservation;

class SoftFailoverStatus extends \Google\Model
{
  /**
   * Default value. This value is unused.
   */
  public const CURRENT_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The failover has been initiated and is being processed.
   */
  public const CURRENT_STATE_INITIATING_FAILOVER = 'INITIATING_FAILOVER';
  /**
   * Datasets are being replicated to the new primary. This is typically the
   * longest stage; its duration depends on the volume of data.
   */
  public const CURRENT_STATE_REPLICATING_DATASET = 'REPLICATING_DATASET';
  /**
   * The current secondary reservation is being promoted to new primary.
   */
  public const CURRENT_STATE_ACTIVATING_RESERVATION = 'ACTIVATING_RESERVATION';
  /**
   * Query routing is being switched to the new primary.
   */
  public const CURRENT_STATE_UPDATING_ROUTING = 'UPDATING_ROUTING';
  /**
   * The last stage of the soft failover process.
   */
  public const CURRENT_STATE_FINALIZING_FAILOVER = 'FINALIZING_FAILOVER';
  /**
   * The failover completed successfully.
   */
  public const CURRENT_STATE_COMPLETED = 'COMPLETED';
  /**
   * Output only. The current stage of the soft failover.
   *
   * @var string
   */
  public $currentState;
  /**
   * Output only. The time at which the reservation entered the current stage.
   *
   * @var string
   */
  public $lastStateChangeTime;

  /**
   * Output only. The current stage of the soft failover.
   *
   * Accepted values: STATE_UNSPECIFIED, INITIATING_FAILOVER,
   * REPLICATING_DATASET, ACTIVATING_RESERVATION, UPDATING_ROUTING,
   * FINALIZING_FAILOVER, COMPLETED
   *
   * @param self::CURRENT_STATE_* $currentState
   */
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  /**
   * @return self::CURRENT_STATE_*
   */
  public function getCurrentState()
  {
    return $this->currentState;
  }
  /**
   * Output only. The time at which the reservation entered the current stage.
   *
   * @param string $lastStateChangeTime
   */
  public function setLastStateChangeTime($lastStateChangeTime)
  {
    $this->lastStateChangeTime = $lastStateChangeTime;
  }
  /**
   * @return string
   */
  public function getLastStateChangeTime()
  {
    return $this->lastStateChangeTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SoftFailoverStatus::class, 'Google_Service_BigQueryReservation_SoftFailoverStatus');
