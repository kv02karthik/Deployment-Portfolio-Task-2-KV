using System.ComponentModel.DataAnnotations;

namespace SDEA2CreditApp.Models;

public class AdditionViewModel
{
    [Required(ErrorMessage = "Enter the first number.")]
    [Display(Name = "X number")]
    public decimal? X { get; set; }

    [Required(ErrorMessage = "Enter the second number.")]
    [Display(Name = "Y number")]
    public decimal? Y { get; set; }

    public bool HasAnswer { get; set; }

    public decimal Answer { get; set; }
}
