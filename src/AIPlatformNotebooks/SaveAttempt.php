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

namespace Google\Service\AIPlatformNotebooks;

class SaveAttempt extends \Google\Model
{
  /**
   * Not used.
   */
  public const FAILURE_REASON_FAILURE_REASON_UNSPECIFIED = 'FAILURE_REASON_UNSPECIFIED';
  /**
   * Jupyter Server never responded.
   */
  public const FAILURE_REASON_NETWORK_ERROR = 'NETWORK_ERROR';
  /**
   * The save timed out.
   */
  public const FAILURE_REASON_TIMEOUT = 'TIMEOUT';
  /**
   * The file changed on disk after JupyterLab loaded it.
   */
  public const FAILURE_REASON_CONFLICT = 'CONFLICT';
  /**
   * The notebook's folder isn't writable.
   */
  public const FAILURE_REASON_PERMISSION_DENIED = 'PERMISSION_DENIED';
  /**
   * The disk is full.
   */
  public const FAILURE_REASON_DISK_FULL = 'DISK_FULL';
  /**
   * Any other failure.
   */
  public const FAILURE_REASON_OTHER_FAILURE = 'OTHER_FAILURE';
  /**
   * Not used.
   */
  public const STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  /**
   * A disk attached to the instance.
   */
  public const STORAGE_TYPE_LOCAL_DISK = 'LOCAL_DISK';
  /**
   * A Cloud Storage bucket mounted with Cloud Storage FUSE.
   */
  public const STORAGE_TYPE_GCS_FUSE = 'GCS_FUSE';
  /**
   * An NFS share.
   */
  public const STORAGE_TYPE_NFS = 'NFS';
  /**
   * Any other storage.
   */
  public const STORAGE_TYPE_OTHER_STORAGE = 'OTHER_STORAGE';
  /**
   * Optional. Time from the save request until Jupyter Server responded or the
   * request failed, in milliseconds.
   *
   * @var string
   */
  public $durationMs;
  /**
   * Optional. Why the save failed. Set only when it failed.
   *
   * @var string
   */
  public $failureReason;
  /**
   * Optional. Where the notebook is stored.
   *
   * @var string
   */
  public $storageType;
  /**
   * Whether the save succeeded.
   *
   * @var bool
   */
  public $succeeded;

  /**
   * Optional. Time from the save request until Jupyter Server responded or the
   * request failed, in milliseconds.
   *
   * @param string $durationMs
   */
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  /**
   * @return string
   */
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  /**
   * Optional. Why the save failed. Set only when it failed.
   *
   * Accepted values: FAILURE_REASON_UNSPECIFIED, NETWORK_ERROR, TIMEOUT,
   * CONFLICT, PERMISSION_DENIED, DISK_FULL, OTHER_FAILURE
   *
   * @param self::FAILURE_REASON_* $failureReason
   */
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  /**
   * @return self::FAILURE_REASON_*
   */
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  /**
   * Optional. Where the notebook is stored.
   *
   * Accepted values: STORAGE_TYPE_UNSPECIFIED, LOCAL_DISK, GCS_FUSE, NFS,
   * OTHER_STORAGE
   *
   * @param self::STORAGE_TYPE_* $storageType
   */
  public function setStorageType($storageType)
  {
    $this->storageType = $storageType;
  }
  /**
   * @return self::STORAGE_TYPE_*
   */
  public function getStorageType()
  {
    return $this->storageType;
  }
  /**
   * Whether the save succeeded.
   *
   * @param bool $succeeded
   */
  public function setSucceeded($succeeded)
  {
    $this->succeeded = $succeeded;
  }
  /**
   * @return bool
   */
  public function getSucceeded()
  {
    return $this->succeeded;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SaveAttempt::class, 'Google_Service_AIPlatformNotebooks_SaveAttempt');
