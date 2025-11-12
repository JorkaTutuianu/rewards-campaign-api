<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\CampaignRepository;
use App\Repositories\MerchantRepository;
use App\Repositories\ProductRepository;
use App\Repositories\RewardRepository;
use App\Repositories\TransactionRepository;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;

class TransactionService extends BaseService
{
    use ApiResponseTrait;
    public function __construct(
               TransactionRepository $transactionRepository,
        public CampaignRepository $campaignRepository,
        public MerchantRepository $merchantRepository,
        public RewardRepository $rewardRepository,
        public ProductRepository $productRepository
    )
    {
        parent::__construct($transactionRepository);
    }


    public function createTransaction(User $user, array $attributes)
    {
        $productId = $attributes['product_id'];
        $product = $this->productRepository->find($productId);
        $merchantId = $product->merchant->id;
        $now = now();

        $campaign = $this->campaignRepository->getCurrentCampaign();

        if (!$campaign) {
            return $this->fail('No active campaign found', 404);
        }

        if (!$this->isActiveTime($now)) {
            return $this->fail('Campaign not active at this hour', 403);
        }

        $transactionId = $this->repository->createProductTransaction([
            'user_id' => $user->id,
            'merchant_id' => $merchantId,
            'product_id' => $productId,
            'price' => $product->price,
        ]);

        $today = $now->toDateString();


        $alreadyRewarded = $this->rewardRepository->hasUserReward($user->id, $campaign->id, $today);

        if ($alreadyRewarded) {
            return $this->success([
                'status' => 'transaction_success',
                'message' => 'Transaction completed, but user already received a reward today.',
                'reward' => null,
            ]);
        }

        $reward = $this->rewardRepository->grantReward($user, $campaign, $transactionId, $today);

        if (!$reward) {
            return $this->success([
                'status' => 'transaction_success',
                'message' => 'Transaction completed, but daily rewards are sold out.',
                'reward' => null,
            ]);
        }

        $merchant = $this->merchantRepository->findLocalized($merchantId);

        return $this->success([
            'status' => 'granted',
            'message' => 'Transaction completed and reward granted successfully.',
            'reward' => [
                'amount' => $reward->amount,
                'merchant' => $merchant,
                'granted_at' => $reward->granted_at,
            ],
        ]);
    }

    private function isActiveTime(Carbon $time): bool
    {
        $hour = (int)$time->format('H');
        return $hour >= 9 && $hour < 20;
    }

    public function getTransactionStatus(User $user, string $locale)
    {
        $campaign = $this->campaignRepository->getCurrentCampaign();

        if (!$campaign) {
            return $this->fail('No active campaign found', 404);
        }

        $today = now()->toDateString();

        $reward = $this->rewardRepository->getUserReward($user->id, $campaign->id, $today);

        if (!$reward) {
            return $this->fail('No reward granted today', 404);
        }

        $merchant = $this->merchantRepository->findLocalized($reward->productTransaction->merchant->id, $locale);

        return $this->success([
            'status' => 'already_won',
            'reward' => [
                'amount' => $reward->amount,
                'merchant' => $merchant,
                'granted_at' => $reward->granted_at,
            ],
        ]);
    }
}
