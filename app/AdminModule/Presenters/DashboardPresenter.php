<?php

namespace App\AdminModule\Presenters;

use App\Model\Facades\OrdersFacade;
use App\Model\Facades\UsersFacade;

class DashboardPresenter extends BasePresenter {
    private OrdersFacade $ordersFacade;
    private UsersFacade $usersFacade;

    public function renderDefault(): void {
        $revenueByCategory = $this->ordersFacade->getRevenueByCategory();
        $productsByCategory = [];

        foreach ($revenueByCategory as $row) {
            $categoryId = $row['category_id'];
            $productsByCategory[$categoryId] = $this->ordersFacade->getRevenueByProduct($categoryId);
        }

        $this->template->revenueByCategory = $revenueByCategory;
        $this->template->productsByCategory = $productsByCategory;

        $latestOrders = $this->ordersFacade->findLatest(5);
        $this->template->latestOrders = $latestOrders;

        $latestUser = $this->usersFacade->getLatestUsers(3);
        $this->template->latestUsers = $latestUser;
    }

    // injections
    public function injectOrdersFacade(OrdersFacade $ordersFacade): void {
        $this->ordersFacade = $ordersFacade;
    }
    public function injectUsersFacade(UsersFacade $usersFacade): void {
        $this->usersFacade = $usersFacade;
    }
}
