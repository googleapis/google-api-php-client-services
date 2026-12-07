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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1BatchChangeMetadataRequestDescriptionJob extends \Google\Model
{
  /**
   * Optional. The name of the job that created the batch change. For example: p
   * rojects/{project_number}/locations/{location_id}/agentTasks/{agent_task_id}
   * /runs/{agent_run_id}
   *
   * @var string
   */
  public $name;
  /**
   * Optional. The start time of the job run that created the batch change.
   *
   * @var string
   */
  public $runTime;

  /**
   * Optional. The name of the job that created the batch change. For example: p
   * rojects/{project_number}/locations/{location_id}/agentTasks/{agent_task_id}
   * /runs/{agent_run_id}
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
   * Optional. The start time of the job run that created the batch change.
   *
   * @param string $runTime
   */
  public function setRunTime($runTime)
  {
    $this->runTime = $runTime;
  }
  /**
   * @return string
   */
  public function getRunTime()
  {
    return $this->runTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1BatchChangeMetadataRequestDescriptionJob::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1BatchChangeMetadataRequestDescriptionJob');
