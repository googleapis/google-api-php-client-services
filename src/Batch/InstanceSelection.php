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

namespace Google\Service\Batch;

class InstanceSelection extends \Google\Collection
{
  protected $collection_key = 'machineTypes';
  protected $bootDiskType = Disk::class;
  protected $bootDiskDataType = '';
  protected $disksType = AttachedDisk::class;
  protected $disksDataType = 'array';
  /**
   * Required. The Compute Engine machine type IDs. Only the machine type ID is
   * supported, such as `n1-standard-16`. Full or partial URLs are not accepted.
   * The total maximum number of machine types across all instance selections is
   * 200. Exceeding this limit results in a validation error with code
   * `INVALID_ARGUMENT`.
   *
   * @var string[]
   */
  public $machineTypes;
  /**
   * Optional. Indicates the preference of this instance selection. Lower number
   * means higher preference. First try is to create a VM based on the machine-
   * type with lowest rank and fallback to next rank based on availability.
   * Machine types and instance selections with the same rank have the same
   * preference.
   *
   * @var int
   */
  public $rank;

  /**
   * Optional. Boot disk to be created and attached to instances created from
   * this selection. It overrides the boot disk specified in the instance
   * properties. (e.g., overriding `boot` disk type to Hyperdisk for 4th-gen
   * machine types)
   *
   * @param Disk $bootDisk
   */
  public function setBootDisk(Disk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  /**
   * @return Disk
   */
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  /**
   * Optional. List of disks to be attached to instances created from this
   * selection. They override the disks specified in the instance properties.
   *
   * @param AttachedDisk[] $disks
   */
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  /**
   * @return AttachedDisk[]
   */
  public function getDisks()
  {
    return $this->disks;
  }
  /**
   * Required. The Compute Engine machine type IDs. Only the machine type ID is
   * supported, such as `n1-standard-16`. Full or partial URLs are not accepted.
   * The total maximum number of machine types across all instance selections is
   * 200. Exceeding this limit results in a validation error with code
   * `INVALID_ARGUMENT`.
   *
   * @param string[] $machineTypes
   */
  public function setMachineTypes($machineTypes)
  {
    $this->machineTypes = $machineTypes;
  }
  /**
   * @return string[]
   */
  public function getMachineTypes()
  {
    return $this->machineTypes;
  }
  /**
   * Optional. Indicates the preference of this instance selection. Lower number
   * means higher preference. First try is to create a VM based on the machine-
   * type with lowest rank and fallback to next rank based on availability.
   * Machine types and instance selections with the same rank have the same
   * preference.
   *
   * @param int $rank
   */
  public function setRank($rank)
  {
    $this->rank = $rank;
  }
  /**
   * @return int
   */
  public function getRank()
  {
    return $this->rank;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(InstanceSelection::class, 'Google_Service_Batch_InstanceSelection');
