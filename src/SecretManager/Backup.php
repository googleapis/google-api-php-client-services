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

namespace Google\Service\SecretManager;

class Backup extends \Google\Model
{
  /**
   * Backup state is unspecified.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The backup is being created.
   */
  public const STATE_CREATING = 'CREATING';
  /**
   * The backup is active and can be used.
   */
  public const STATE_ACTIVE = 'ACTIVE';
  /**
   * The backup is being updated.
   */
  public const STATE_UPDATING = 'UPDATING';
  /**
   * The backup creation or update failed.
   */
  public const STATE_FAILED = 'FAILED';
  /**
   * Output only. Time at which the backup resource was created.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. Used for optimistic concurrency control as a way to help prevent
   * simultaneous updates of a backup from overwriting each other.
   *
   * @var string
   */
  public $etag;
  /**
   * Optional. Labels with user-defined metadata.
   *
   * @var string[]
   */
  public $labels;
  /**
   * Identifier. Resource name of the backup. Format:
   * `projects/{project}/locations/{location}/backups/{backup}`
   *
   * @var string
   */
  public $name;
  /**
   * Required. Immutable. Resource name of the Secret that this backup is for.
   * The source Secret can be in a different region than the Backup. This field
   * is immutable after creation. Formats: -
   * `projects/{project}/locations/{location}/secrets/{secret}` (for regional
   * secrets) - `projects/{project}/secrets/{secret}` (for global secrets)
   *
   * @var string
   */
  public $sourceSecret;
  /**
   * Output only. Creation time of the source Secret at the moment the backup
   * was initiated.
   *
   * @var string
   */
  public $sourceSecretCreateTime;
  /**
   * Output only. Current state of the Backup.
   *
   * @var string
   */
  public $state;
  /**
   * Output only. Time at which the backup resource was last updated.
   *
   * @var string
   */
  public $updateTime;
  /**
   * Output only. Number of non-destroyed secret versions contained in this
   * backup.
   *
   * @var int
   */
  public $versionCount;

  /**
   * Output only. Time at which the backup resource was created.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Optional. Used for optimistic concurrency control as a way to help prevent
   * simultaneous updates of a backup from overwriting each other.
   *
   * @param string $etag
   */
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  /**
   * @return string
   */
  public function getEtag()
  {
    return $this->etag;
  }
  /**
   * Optional. Labels with user-defined metadata.
   *
   * @param string[] $labels
   */
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  /**
   * @return string[]
   */
  public function getLabels()
  {
    return $this->labels;
  }
  /**
   * Identifier. Resource name of the backup. Format:
   * `projects/{project}/locations/{location}/backups/{backup}`
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Required. Immutable. Resource name of the Secret that this backup is for.
   * The source Secret can be in a different region than the Backup. This field
   * is immutable after creation. Formats: -
   * `projects/{project}/locations/{location}/secrets/{secret}` (for regional
   * secrets) - `projects/{project}/secrets/{secret}` (for global secrets)
   *
   * @param string $sourceSecret
   */
  public function setSourceSecret($sourceSecret)
  {
    $this->sourceSecret = $sourceSecret;
  }
  /**
   * @return string
   */
  public function getSourceSecret()
  {
    return $this->sourceSecret;
  }
  /**
   * Output only. Creation time of the source Secret at the moment the backup
   * was initiated.
   *
   * @param string $sourceSecretCreateTime
   */
  public function setSourceSecretCreateTime($sourceSecretCreateTime)
  {
    $this->sourceSecretCreateTime = $sourceSecretCreateTime;
  }
  /**
   * @return string
   */
  public function getSourceSecretCreateTime()
  {
    return $this->sourceSecretCreateTime;
  }
  /**
   * Output only. Current state of the Backup.
   *
   * Accepted values: STATE_UNSPECIFIED, CREATING, ACTIVE, UPDATING, FAILED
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
   * Output only. Time at which the backup resource was last updated.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  /**
   * Output only. Number of non-destroyed secret versions contained in this
   * backup.
   *
   * @param int $versionCount
   */
  public function setVersionCount($versionCount)
  {
    $this->versionCount = $versionCount;
  }
  /**
   * @return int
   */
  public function getVersionCount()
  {
    return $this->versionCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Backup::class, 'Google_Service_SecretManager_Backup');
