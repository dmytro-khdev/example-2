<?php

namespace App\Http\Requests\V1\Admin\Purchase;

use App\Exceptions\ValidationException;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *      title="Purchase request",
 *      description="Purchase request body data",
 *      type="object",
 *      required={"user_id", "purchasable_id", "purchasable_type", "payment_method", "cost"}
 * ),
* @OA\Property( property="user_id", type="int", title="User_id"),
* @OA\Property( property="entity_id", type="int", title="Entity_id"),
* @OA\Property( property="type", type="varchar", title="Purchasable_type: course, module", example="course"),
* @OA\Property( property="payment_method", type="varchar", title="Payment_method", example="liqpay"),
* @OA\Property( property="cost", type="varchar", title="Cost", example="100"),
 */
class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @throws ValidationException
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:'.User::class.',id'],
            'entity_id' => ['required', 'exists:'.$this->getPurchasableType($this->type).',id'],
            'type' => ['required'],
            'payment_method' => ['required'],
            'cost' => ['required'],
        ];
    }

    /**
     * @throws ValidationException
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);

        $data['purchasable_type'] = $this->getPurchasableType($data['type']);
        $data['purchasable_id'] = $data['entity_id'];

        return $data;
    }


    /**
     * @throws ValidationException
     */
    private function getPurchasableType(string $type): string
    {
        if (isset(Purchase::ENTITIES_FOR_PURCHASE[$type])) {
            return Purchase::ENTITIES_FOR_PURCHASE[$type];
        }

        throw new ValidationException('The type of Purchase does not exist. Available types: '
            . implode(', ', array_keys(Purchase::ENTITIES_FOR_PURCHASE)));
    }
}
