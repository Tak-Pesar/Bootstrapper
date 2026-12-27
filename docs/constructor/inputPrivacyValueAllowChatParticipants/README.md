[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPrivacyValueAllowChatParticipants

# inputPrivacyValueAllowChatParticipants

Allow only participants of certain chats

```tl
inputPrivacyValueAllowChatParticipants#840649cf chats:Vector<long> = InputPrivacyRule;
```

* ID : `#840649cf`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPrivacyValueAllowChatParticipants/](https://tl.liveproto.dev/constructor/inputPrivacyValueAllowChatParticipants/)
* Telegram docs : [core.telegram.org/constructor/inputPrivacyValueAllowChatParticipants](https://core.telegram.org/constructor/inputPrivacyValueAllowChatParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chats` | `Vector<long>` | Required | Allowed chat IDs (either a chat or a supergroup ID, verbatim the way it is received in the constructor (i.e. unlike with bot API IDs, here group and supergroup IDs should be treated in the same way)) |

## Type

[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)

Other constructors of this type : [`inputPrivacyValueAllowContacts`](../../constructor/inputPrivacyValueAllowContacts/README.md) , [`inputPrivacyValueAllowAll`](../../constructor/inputPrivacyValueAllowAll/README.md) , [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) , [`inputPrivacyValueDisallowContacts`](../../constructor/inputPrivacyValueDisallowContacts/README.md) , [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md) , [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md) , [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`inputPrivacyValueAllowCloseFriends`](../../constructor/inputPrivacyValueAllowCloseFriends/README.md) , [`inputPrivacyValueAllowPremium`](../../constructor/inputPrivacyValueAllowPremium/README.md) , [`inputPrivacyValueAllowBots`](../../constructor/inputPrivacyValueAllowBots/README.md) , [`inputPrivacyValueDisallowBots`](../../constructor/inputPrivacyValueDisallowBots/README.md)

## Related

[`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`inputPrivacyValueAllowAll`](../../constructor/inputPrivacyValueAllowAll/README.md) , [`inputPrivacyValueAllowBots`](../../constructor/inputPrivacyValueAllowBots/README.md) , [`inputPrivacyValueAllowContacts`](../../constructor/inputPrivacyValueAllowContacts/README.md) , [`inputPrivacyValueAllowPremium`](../../constructor/inputPrivacyValueAllowPremium/README.md) , [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) , [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
