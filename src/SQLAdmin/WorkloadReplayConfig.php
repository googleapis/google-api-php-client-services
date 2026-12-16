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

namespace Google\Service\SQLAdmin;

class WorkloadReplayConfig extends \Google\Model
{
  /**
   * Default value. This value is unused.
   */
  public const REPLAY_MODE_REPLAY_MODE_UNSPECIFIED = 'REPLAY_MODE_UNSPECIFIED';
  /**
   * Live workload replay mode.
   */
  public const REPLAY_MODE_LIVE = 'LIVE';
  /**
   * Offline (delayed) workload replay mode.
   */
  public const REPLAY_MODE_OFFLINE = 'OFFLINE';
  /**
   * Default value. This value is unused.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * Workload replay is currently running.
   */
  public const STATE_RUNNING = 'RUNNING';
  /**
   * Workload replay completed successfully. Cloud SQL sets this state when all
   * captured workload files finish replaying or when you explicitly stop the
   * replay.
   */
  public const STATE_COMPLETED = 'COMPLETED';
  /**
   * Workload replay failed.
   */
  public const STATE_FAILED = 'FAILED';
  /**
   * Workload replay was terminated automatically. Cloud SQL sets this state
   * when it automatically stops the replay because of a conflicting operation.
   */
  public const STATE_TERMINATED = 'TERMINATED';
  /**
   * Output only. The end time of the workload replay. This field is unset while
   * the replay is running.
   *
   * @var string
   */
  public $endTime;
  /**
   * Output only. The mode of the workload replay.
   *
   * @var string
   */
  public $replayMode;
  /**
   * Output only. The name of the source instance, excluding the project ID,
   * where the workload was captured.
   *
   * @var string
   */
  public $sourceInstance;
  /**
   * Output only. The start time of the workload replay.
   *
   * @var string
   */
  public $startTime;
  /**
   * Output only. The state of the workload replay.
   *
   * @var string
   */
  public $state;
  /**
   * Output only. The ID of the captured workload being replayed.
   *
   * @var string
   */
  public $workloadId;

  /**
   * Output only. The end time of the workload replay. This field is unset while
   * the replay is running.
   *
   * @param string $endTime
   */
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  /**
   * @return string
   */
  public function getEndTime()
  {
    return $this->endTime;
  }
  /**
   * Output only. The mode of the workload replay.
   *
   * Accepted values: REPLAY_MODE_UNSPECIFIED, LIVE, OFFLINE
   *
   * @param self::REPLAY_MODE_* $replayMode
   */
  public function setReplayMode($replayMode)
  {
    $this->replayMode = $replayMode;
  }
  /**
   * @return self::REPLAY_MODE_*
   */
  public function getReplayMode()
  {
    return $this->replayMode;
  }
  /**
   * Output only. The name of the source instance, excluding the project ID,
   * where the workload was captured.
   *
   * @param string $sourceInstance
   */
  public function setSourceInstance($sourceInstance)
  {
    $this->sourceInstance = $sourceInstance;
  }
  /**
   * @return string
   */
  public function getSourceInstance()
  {
    return $this->sourceInstance;
  }
  /**
   * Output only. The start time of the workload replay.
   *
   * @param string $startTime
   */
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  /**
   * @return string
   */
  public function getStartTime()
  {
    return $this->startTime;
  }
  /**
   * Output only. The state of the workload replay.
   *
   * Accepted values: STATE_UNSPECIFIED, RUNNING, COMPLETED, FAILED, TERMINATED
   *
   * @param self::STATE_* $state
   */
  public function setState($state)
  {
    $this->state = $state;
  }
  /**
   * @return self::STATE_*
   */
  public function getState()
  {
    return $this->state;
  }
  /**
   * Output only. The ID of the captured workload being replayed.
   *
   * @param string $workloadId
   */
  public function setWorkloadId($workloadId)
  {
    $this->workloadId = $workloadId;
  }
  /**
   * @return string
   */
  public function getWorkloadId()
  {
    return $this->workloadId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(WorkloadReplayConfig::class, 'Google_Service_SQLAdmin_WorkloadReplayConfig');
