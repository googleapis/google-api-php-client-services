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

class WorkloadCaptureConfig extends \Google\Model
{
  /**
   * Default value. This value is unused.
   */
  public const CAPTURE_MODE_CAPTURE_MODE_UNSPECIFIED = 'CAPTURE_MODE_UNSPECIFIED';
  /**
   * Captures the workload on the primary instance without live replay.
   */
  public const CAPTURE_MODE_CAPTURE_ONLY = 'CAPTURE_ONLY';
  /**
   * Captures the workload and simultaneously replays it on a live replay
   * instance.
   */
  public const CAPTURE_MODE_CAPTURE_AND_LIVE_REPLAY = 'CAPTURE_AND_LIVE_REPLAY';
  /**
   * Default value. This value is unused.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * Workload capture is currently running.
   */
  public const STATE_RUNNING = 'RUNNING';
  /**
   * Workload capture completed successfully. Cloud SQL sets this state when you
   * explicitly stop the capture.
   */
  public const STATE_COMPLETED = 'COMPLETED';
  /**
   * Workload capture failed.
   */
  public const STATE_FAILED = 'FAILED';
  /**
   * Workload capture was terminated automatically. Cloud SQL sets this state
   * when it automatically stops the capture because of a conflicting operation
   * or because the capture reached its maximum duration.
   */
  public const STATE_TERMINATED = 'TERMINATED';
  /**
   * Output only. The base backup ID associated with the workload capture.
   *
   * @var string
   */
  public $backupId;
  /**
   * Output only. The mode of the workload capture.
   *
   * @var string
   */
  public $captureMode;
  /**
   * Output only. The end time of the workload capture. This field is unset
   * while the capture is running.
   *
   * @var string
   */
  public $endTime;
  /**
   * Output only. The maximum duration for this workload capture.
   *
   * @var string
   */
  public $maxCaptureDuration;
  /**
   * Output only. The name of the replay instance, excluding the project ID, if
   * live replay is enabled.
   *
   * @var string
   */
  public $replayInstance;
  /**
   * Output only. The retention period in days for the captured workload.
   *
   * @var int
   */
  public $retentionDays;
  /**
   * Output only. The start time of the workload capture.
   *
   * @var string
   */
  public $startTime;
  /**
   * Output only. The state of the workload capture.
   *
   * @var string
   */
  public $state;
  /**
   * Output only. The ID of the captured workload.
   *
   * @var string
   */
  public $workloadId;

  /**
   * Output only. The base backup ID associated with the workload capture.
   *
   * @param string $backupId
   */
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  /**
   * @return string
   */
  public function getBackupId()
  {
    return $this->backupId;
  }
  /**
   * Output only. The mode of the workload capture.
   *
   * Accepted values: CAPTURE_MODE_UNSPECIFIED, CAPTURE_ONLY,
   * CAPTURE_AND_LIVE_REPLAY
   *
   * @param self::CAPTURE_MODE_* $captureMode
   */
  public function setCaptureMode($captureMode)
  {
    $this->captureMode = $captureMode;
  }
  /**
   * @return self::CAPTURE_MODE_*
   */
  public function getCaptureMode()
  {
    return $this->captureMode;
  }
  /**
   * Output only. The end time of the workload capture. This field is unset
   * while the capture is running.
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
   * Output only. The maximum duration for this workload capture.
   *
   * @param string $maxCaptureDuration
   */
  public function setMaxCaptureDuration($maxCaptureDuration)
  {
    $this->maxCaptureDuration = $maxCaptureDuration;
  }
  /**
   * @return string
   */
  public function getMaxCaptureDuration()
  {
    return $this->maxCaptureDuration;
  }
  /**
   * Output only. The name of the replay instance, excluding the project ID, if
   * live replay is enabled.
   *
   * @param string $replayInstance
   */
  public function setReplayInstance($replayInstance)
  {
    $this->replayInstance = $replayInstance;
  }
  /**
   * @return string
   */
  public function getReplayInstance()
  {
    return $this->replayInstance;
  }
  /**
   * Output only. The retention period in days for the captured workload.
   *
   * @param int $retentionDays
   */
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  /**
   * @return int
   */
  public function getRetentionDays()
  {
    return $this->retentionDays;
  }
  /**
   * Output only. The start time of the workload capture.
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
   * Output only. The state of the workload capture.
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
   * Output only. The ID of the captured workload.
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
class_alias(WorkloadCaptureConfig::class, 'Google_Service_SQLAdmin_WorkloadCaptureConfig');
