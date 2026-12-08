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

class ResourceUsage extends \Google\Model
{
  /**
   * Size of the boot disk's filesystem, in bytes.
   *
   * @var string
   */
  public $bootDiskTotalBytes;
  /**
   * Highest share of the boot disk's space in use, from 0 to 100.
   *
   * @var int
   */
  public $bootDiskUsedPercent;
  /**
   * The highest CPU utilization over a single sample, from 0 to 100.
   *
   * @var int
   */
  public $cpuUtilizationMaxPercent;
  /**
   * Share of the time that the vCPUs were busy, from 0 to 100.
   *
   * @var int
   */
  public $cpuUtilizationPercent;
  /**
   * Size of the data disk's filesystem, in bytes.
   *
   * @var string
   */
  public $dataDiskTotalBytes;
  /**
   * Highest share of the data disk's space in use, from 0 to 100.
   *
   * @var int
   */
  public $dataDiskUsedPercent;
  /**
   * Number of GPUs sampled. Unset when there are none.
   *
   * @var int
   */
  public $gpuCount;
  /**
   * Share of GPU memory in use, from 0 to 100, averaged over the GPUs.
   *
   * @var int
   */
  public $gpuMemoryUsedPercent;
  /**
   * GPU utilization, from 0 to 100, averaged over the GPUs.
   *
   * @var int
   */
  public $gpuUtilizationPercent;
  /**
   * Optional. Length of the window, in milliseconds.
   *
   * @var string
   */
  public $windowMs;

  /**
   * Size of the boot disk's filesystem, in bytes.
   *
   * @param string $bootDiskTotalBytes
   */
  public function setBootDiskTotalBytes($bootDiskTotalBytes)
  {
    $this->bootDiskTotalBytes = $bootDiskTotalBytes;
  }
  /**
   * @return string
   */
  public function getBootDiskTotalBytes()
  {
    return $this->bootDiskTotalBytes;
  }
  /**
   * Highest share of the boot disk's space in use, from 0 to 100.
   *
   * @param int $bootDiskUsedPercent
   */
  public function setBootDiskUsedPercent($bootDiskUsedPercent)
  {
    $this->bootDiskUsedPercent = $bootDiskUsedPercent;
  }
  /**
   * @return int
   */
  public function getBootDiskUsedPercent()
  {
    return $this->bootDiskUsedPercent;
  }
  /**
   * The highest CPU utilization over a single sample, from 0 to 100.
   *
   * @param int $cpuUtilizationMaxPercent
   */
  public function setCpuUtilizationMaxPercent($cpuUtilizationMaxPercent)
  {
    $this->cpuUtilizationMaxPercent = $cpuUtilizationMaxPercent;
  }
  /**
   * @return int
   */
  public function getCpuUtilizationMaxPercent()
  {
    return $this->cpuUtilizationMaxPercent;
  }
  /**
   * Share of the time that the vCPUs were busy, from 0 to 100.
   *
   * @param int $cpuUtilizationPercent
   */
  public function setCpuUtilizationPercent($cpuUtilizationPercent)
  {
    $this->cpuUtilizationPercent = $cpuUtilizationPercent;
  }
  /**
   * @return int
   */
  public function getCpuUtilizationPercent()
  {
    return $this->cpuUtilizationPercent;
  }
  /**
   * Size of the data disk's filesystem, in bytes.
   *
   * @param string $dataDiskTotalBytes
   */
  public function setDataDiskTotalBytes($dataDiskTotalBytes)
  {
    $this->dataDiskTotalBytes = $dataDiskTotalBytes;
  }
  /**
   * @return string
   */
  public function getDataDiskTotalBytes()
  {
    return $this->dataDiskTotalBytes;
  }
  /**
   * Highest share of the data disk's space in use, from 0 to 100.
   *
   * @param int $dataDiskUsedPercent
   */
  public function setDataDiskUsedPercent($dataDiskUsedPercent)
  {
    $this->dataDiskUsedPercent = $dataDiskUsedPercent;
  }
  /**
   * @return int
   */
  public function getDataDiskUsedPercent()
  {
    return $this->dataDiskUsedPercent;
  }
  /**
   * Number of GPUs sampled. Unset when there are none.
   *
   * @param int $gpuCount
   */
  public function setGpuCount($gpuCount)
  {
    $this->gpuCount = $gpuCount;
  }
  /**
   * @return int
   */
  public function getGpuCount()
  {
    return $this->gpuCount;
  }
  /**
   * Share of GPU memory in use, from 0 to 100, averaged over the GPUs.
   *
   * @param int $gpuMemoryUsedPercent
   */
  public function setGpuMemoryUsedPercent($gpuMemoryUsedPercent)
  {
    $this->gpuMemoryUsedPercent = $gpuMemoryUsedPercent;
  }
  /**
   * @return int
   */
  public function getGpuMemoryUsedPercent()
  {
    return $this->gpuMemoryUsedPercent;
  }
  /**
   * GPU utilization, from 0 to 100, averaged over the GPUs.
   *
   * @param int $gpuUtilizationPercent
   */
  public function setGpuUtilizationPercent($gpuUtilizationPercent)
  {
    $this->gpuUtilizationPercent = $gpuUtilizationPercent;
  }
  /**
   * @return int
   */
  public function getGpuUtilizationPercent()
  {
    return $this->gpuUtilizationPercent;
  }
  /**
   * Optional. Length of the window, in milliseconds.
   *
   * @param string $windowMs
   */
  public function setWindowMs($windowMs)
  {
    $this->windowMs = $windowMs;
  }
  /**
   * @return string
   */
  public function getWindowMs()
  {
    return $this->windowMs;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ResourceUsage::class, 'Google_Service_AIPlatformNotebooks_ResourceUsage');
