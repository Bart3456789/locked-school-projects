using UnityEngine;

public class HitboxTrigger : MonoBehaviour
{
    public int damage = 1;

    void OnTriggerEnter2D(Collider2D other)
    {
        if (other.CompareTag("Enemy"))
        {
            SkeletonAI enemy = other.GetComponent<SkeletonAI>();
            if (enemy != null)
            {
                enemy.TakeDamage(damage);
            }
        }
    }
}