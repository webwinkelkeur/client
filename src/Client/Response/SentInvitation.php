<?php
namespace WebwinkelKeur\Client\Response;

use WebwinkelKeur\Client\ResponseAbstract;

class SentInvitation extends ResponseAbstract
{
    public function __construct($invitationData)
    {
        $this->data['order'] = $invitationData->order;
        $this->data['delay'] = $invitationData->delay;
        $this->data['created'] = new \DateTimeImmutable($invitationData->datetimes->created);
        $this->data['scheduled'] = new \DateTimeImmutable($invitationData->datetimes->scheduled);
        // The API returns false for invitations that haven't been sent yet.
        $this->data['sent'] = $invitationData->datetimes->sent
            ? new \DateTimeImmutable($invitationData->datetimes->sent)
            : null;
    }

    /**
     * @deprecated The API no longer returns customer email addresses.
     * @return null
     */
    public function getEmail()
    {
        return null;
    }

    public function getOrderNumber()
    {
        return $this->getData('order');
    }

    public function getDelay()
    {
        return $this->getData('delay');
    }

    public function getCreatedAt()
    {
        return $this->getData('created');
    }

    public function getScheduledAt()
    {
        return $this->getData('scheduled');
    }

    /**
     * @return \DateTimeImmutable|null Null if the invitation hasn't been sent yet.
     */
    public function getSentAt()
    {
        return $this->getData('sent');
    }
}
