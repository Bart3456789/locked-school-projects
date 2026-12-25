using UnityEngine;
using UnityEngine.InputSystem;

public class PlayerAttack : MonoBehaviour
{
    public GameObject attackHitbox;
    public float attackDuration = 0.2f;
    public int attackDamage = 1;

    private bool isAttacking = false;
    private float attackTimer = 0f;

    void Update()
    {
        if (Mouse.current.leftButton.wasPressedThisFrame && !isAttacking)
            StartAttack();

        if (isAttacking)
        {
            attackTimer -= Time.deltaTime;
            if (attackTimer <= 0f)
                StopAttack();
        }
    }

    void StartAttack()
    {
        isAttacking = true;
        attackTimer = attackDuration;
        attackHitbox.SetActive(true);
    }

    void StopAttack()
    {
        isAttacking = false;
        attackHitbox.SetActive(false);
    }
}