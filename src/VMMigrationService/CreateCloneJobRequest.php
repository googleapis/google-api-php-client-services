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

namespace Google\Service\VMMigrationService;

class CreateCloneJobRequest extends \Google\Model
{
  protected $cloneJobType = CloneJob::class;
  protected $cloneJobDataType = '';
  /**
   * Required. The clone job identifier.
   *
   * @var string
   */
  public $cloneJobId;
  /**
   * Required. The Clone's parent.
   *
   * @var string
   */
  public $parent;
  /**
   * A request ID to identify requests. Specify a unique request ID so that if
   * you must retry your request, the server will know to ignore the request if
   * it has already been completed. The server will guarantee that for at least
   * 60 minutes since the first request. For example, consider a situation where
   * you make an initial request and the request times out. If you make the
   * request again with the same request ID, the server can check if original
   * operation with the same request ID was received, and if so, will ignore the
   * second request. This prevents clients from accidentally creating duplicate
   * commitments. The request ID must be a valid UUID with the exception that
   * zero UUID is not supported (00000000-0000-0000-0000-000000000000).
   *
   * @var string
   */
  public $requestId;

  /**
   * Required. The clone request body.
   *
   * @param CloneJob $cloneJob
   */
  public function setCloneJob(CloneJob $cloneJob)
  {
    $this->cloneJob = $cloneJob;
  }
  /**
   * @return CloneJob
   */
  public function getCloneJob()
  {
    return $this->cloneJob;
  }
  /**
   * Required. The clone job identifier.
   *
   * @param string $cloneJobId
   */
  public function setCloneJobId($cloneJobId)
  {
    $this->cloneJobId = $cloneJobId;
  }
  /**
   * @return string
   */
  public function getCloneJobId()
  {
    return $this->cloneJobId;
  }
  /**
   * Required. The Clone's parent.
   *
   * @param string $parent
   */
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  /**
   * @return string
   */
  public function getParent()
  {
    return $this->parent;
  }
  /**
   * A request ID to identify requests. Specify a unique request ID so that if
   * you must retry your request, the server will know to ignore the request if
   * it has already been completed. The server will guarantee that for at least
   * 60 minutes since the first request. For example, consider a situation where
   * you make an initial request and the request times out. If you make the
   * request again with the same request ID, the server can check if original
   * operation with the same request ID was received, and if so, will ignore the
   * second request. This prevents clients from accidentally creating duplicate
   * commitments. The request ID must be a valid UUID with the exception that
   * zero UUID is not supported (00000000-0000-0000-0000-000000000000).
   *
   * @param string $requestId
   */
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  /**
   * @return string
   */
  public function getRequestId()
  {
    return $this->requestId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CreateCloneJobRequest::class, 'Google_Service_VMMigrationService_CreateCloneJobRequest');
