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

class BatchCreateMigratingVmsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  /**
   * Optional. A request ID to identify the batch request. Specify a unique
   * request ID so that if you must retry your request, the server will know to
   * ignore the request if it has already been completed. It is also used to
   * derive request IDs for the individual requests in the batch that do not set
   * one. The request ID must be a valid UUID with the exception that the zero
   * UUID `00000000-0000-0000-0000-000000000000` is not supported.
   *
   * @var string
   */
  public $requestId;
  protected $requestsType = CreateMigratingVmRequest::class;
  protected $requestsDataType = 'array';

  /**
   * Optional. A request ID to identify the batch request. Specify a unique
   * request ID so that if you must retry your request, the server will know to
   * ignore the request if it has already been completed. It is also used to
   * derive request IDs for the individual requests in the batch that do not set
   * one. The request ID must be a valid UUID with the exception that the zero
   * UUID `00000000-0000-0000-0000-000000000000` is not supported.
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
  /**
   * Required. The request messages specifying the MigratingVms to create. A
   * maximum of 50 requests can be sent in a batch.
   *
   * @param CreateMigratingVmRequest[] $requests
   */
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  /**
   * @return CreateMigratingVmRequest[]
   */
  public function getRequests()
  {
    return $this->requests;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(BatchCreateMigratingVmsRequest::class, 'Google_Service_VMMigrationService_BatchCreateMigratingVmsRequest');
